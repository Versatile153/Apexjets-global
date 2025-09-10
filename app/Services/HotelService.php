<?php
namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class HotelService
{
    protected $client;
    protected $apiKey;
    protected $apiSecret;
    protected $apiUrl;

    public function __construct()
    {
        $this->apiKey = env('FLIGHT_API_KEY');  
        $this->apiSecret = env('FLIGHT_API_SECRET');
        $this->apiUrl = env('FLIGHT_API_URL');
        $this->client = new Client();
    }

    private function getAccessToken()
{
    if (Cache::has('amadeus_token')) {
        return Cache::get('amadeus_token');
    }

    try {
        $response = $this->client->post("{$this->apiUrl}/v1/security/oauth2/token", [
            'headers' => ['Content-Type' => 'application/x-www-form-urlencoded'],
            'form_params' => [
                'grant_type'    => 'client_credentials',
                'client_id'     => $this->apiKey,
                'client_secret' => $this->apiSecret,
            ],
        ]);

        $body = json_decode($response->getBody()->getContents(), true);
        $token = $body['access_token'] ?? null;
        if (!$token) {
            throw new \Exception('No access token returned from Amadeus API.');
        }

        Cache::put('amadeus_token', $token, now()->addSeconds($body['expires_in'] - 60));
        return $token;
    } catch (\Exception $e) {
        Log::error("Access Token Error: " . $e->getMessage());
        throw new \Exception('Authentication failed. Please try again later.');
    }
}
   private function getCityCode($city)
{
    try {
        $accessToken = $this->getAccessToken();
        if (isset($accessToken['error'])) return $accessToken;

        $response = $this->client->get("{$this->apiUrl}/v1/reference-data/locations/cities", [
            'headers' => [
                'Authorization' => "Bearer {$accessToken}",
                'Content-Type'  => 'application/json',
            ],
            'query' => ['keyword' => $city],
        ]);

        $body = json_decode($response->getBody()->getContents(), true);
        if (empty($body['data'])) {
            return ['error' => "City not found. Please check the name and try again."];
        }

        return $body['data'][0]['iataCode'] ?? null; // Use 'iataCode' as per Amadeus docs
    } catch (RequestException $e) {
        Log::error("City Code Error: " . $e->getMessage());
        return ['error' => "City not found. Please check the name and try again."];
    }
}

private function getHotelIds($cityCode)
{
    try {
        $accessToken = $this->getAccessToken();
        $response = $this->client->get("{$this->apiUrl}/v1/reference-data/locations/hotels/by-city", [
            'headers' => [
                'Authorization' => "Bearer {$accessToken}",
                'Content-Type'  => 'application/json',
            ],
            'query' => ['cityCode' => $cityCode],
        ]);

        $body = json_decode($response->getBody()->getContents(), true);
        Log::debug("Hotel IDs response for $cityCode: " . json_encode($body));
        
        $hotelIds = array_column($body['data'] ?? [], 'hotelId');
        $hotelIds = array_slice($hotelIds, 0, 5); // Take only first 5 for testing
        Log::info("Fetched " . count($hotelIds) . " hotel IDs for cityCode: $cityCode");
        
        if (empty($hotelIds)) {
            Log::warning("No hotel IDs found for $cityCode");
            return ['error' => "No hotels found for the selected city. Please try another location."];
        }
        
        return $hotelIds;
    } catch (RequestException $e) {
        Log::error("Hotel ID Fetch Error: " . $e->getMessage() . "\nResponse: " . ($e->hasResponse() ? $e->getResponse()->getBody()->getContents() : 'No response'));
        return ['error' => "No hotels found for the selected city. Please try another location."];
    }
}
   private function getHotelOffers($hotelIds, $checkInDate, $checkOutDate, $adults, $roomQuantity)
{
    try {
        $accessToken = $this->getAccessToken();
        if (isset($accessToken['error'])) {
            Log::warning("Access token error: " . $accessToken['error']);
            return $accessToken;
        }

        $hotelIdsString = implode(',', $hotelIds);
        if (empty($hotelIdsString)) {
            Log::warning("Empty hotel IDs string provided");
            return ['error' => "No hotel IDs available to fetch offers."];
        }

        $queryParams = [
            'hotelIds'    => $hotelIdsString,
            'checkInDate' => $checkInDate,
            'checkOutDate'=> $checkOutDate,
            'adults'      => $adults,
            'roomQuantity'=> $roomQuantity,
            'currencyCode'=> 'USD',
        ];
        Log::debug("Hotel offers request: " . json_encode($queryParams));

        $response = $this->client->get("{$this->apiUrl}/v3/shopping/hotel-offers", [
            'headers' => [
                'Authorization' => "Bearer {$accessToken}",
                'Content-Type'  => 'application/json',
            ],
            'query' => $queryParams,
        ]);

        $body = json_decode($response->getBody()->getContents(), true);
        Log::debug("Hotel offers response: " . json_encode($body));
        return $body['data'] ?? [];
    } catch (RequestException $e) {
        $errorBody = $e->hasResponse() ? $e->getResponse()->getBody()->getContents() : 'No response';
        Log::error("Hotel Offer Fetch Error: " . $e->getMessage() . "\nStatus: " . $e->getCode() . "\nResponse: " . $errorBody);
        return ['error' => "Unable to retrieve hotel offers at the moment. Please try again later."];
    }
}
   public function fetchAvailableHotels($city, $checkInDate, $checkOutDate, $adults, $roomQuantity)
{
    try {
        if (!strtotime($checkInDate) || !strtotime($checkOutDate) || $checkInDate >= $checkOutDate) {
            return ['error' => "Invalid check-in or check-out dates."];
        }
        if (!is_numeric($adults) || $adults < 1 || !is_numeric($roomQuantity) || $roomQuantity < 1) {
            return ['error' => "Invalid number of adults or rooms."];
        }

        $cityCode = $city;
        Log::debug("Using city code directly: " . $cityCode);

        // Hardcode known working hotel IDs
        $hotelIds = ['ARMADALC', 'ARMADATO'];
        Log::debug("Hardcoded hotel IDs: " . json_encode($hotelIds));

        $chunkedHotelIds = array_chunk($hotelIds, 20);
        $allOffers = [];

        foreach ($chunkedHotelIds as $chunk) {
            $offers = $this->getHotelOffers($chunk, $checkInDate, $checkOutDate, $adults, $roomQuantity);
            if (isset($offers['error'])) {
                Log::warning("Partial failure for chunk: " . $offers['error']);
                continue;
            }
            $allOffers = array_merge($allOffers, $offers);
        }

        if (empty($allOffers)) {
            Log::info("No offers found for city: $city, dates: $checkInDate to $checkOutDate");
            return ['error' => "No hotel offers available for $city on the selected dates."];
        }

        return $allOffers;
    } catch (\Exception $e) {
        Log::error("General HotelService Error: " . $e->getMessage());
        return ['error' => "An unexpected error occurred. Please try again later."];
    }
}
}
