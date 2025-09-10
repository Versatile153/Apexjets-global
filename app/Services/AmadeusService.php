<?php
namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class AmadeusService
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

    // Get the access token from Amadeus
    private function getAccessToken()
    {
        try {
            $response = $this->client->post("{$this->apiUrl}/v1/security/oauth2/token", [
                'headers' => [
                    'Content-Type' => 'application/x-www-form-urlencoded',
                ],
                'form_params' => [
                    'grant_type'    => 'client_credentials',
                    'client_id'     => $this->apiKey,
                    'client_secret' => $this->apiSecret,
                ],
            ]);

            $body = json_decode($response->getBody()->getContents(), true);

            if (!isset($body['access_token'])) {
                throw new \Exception("Failed to retrieve access token");
            }

            return $body['access_token'];
        } catch (RequestException $e) {
            throw new \Exception("Error fetching access token: " . $e->getMessage());
        }
    }
public function searchFlights($origin, $destination, $departureDate, $passengers = 1, $returnDate = null)
{
    try {
        // Prevent invalid searches
        if ($origin === $destination) {
            return [
                'error' => true,
                'message' => "Origin and destination cannot be the same."
            ];
        }

        $accessToken = $this->getAccessToken();

        // Ensure date format is YYYY-MM-DD
        $departureDate = date('Y-m-d', strtotime($departureDate));

        $query = [
            'originLocationCode'      => $origin,
            'destinationLocationCode' => $destination,
            'departureDate'           => $departureDate,
            'adults'                  => $passengers,
            'currencyCode'            => 'USD',
            'max'                     => 10,
        ];

        if ($returnDate) {
            $query['returnDate'] = date('Y-m-d', strtotime($returnDate));
        }

        $response = $this->client->get("{$this->apiUrl}/v2/shopping/flight-offers", [
            'headers' => [
                'Authorization' => "Bearer {$accessToken}",
                'Content-Type'  => 'application/json',
            ],
            'query' => $query,
        ]);

        $body = json_decode($response->getBody()->getContents(), true);

        if (!isset($body['data']) || empty($body['data'])) {
            return [
                'error' => true,
                'message' => "No flight offers found for the selected route."
            ];
        }

        return $body;

    } catch (RequestException $e) {
        $statusCode = $e->getResponse() ? $e->getResponse()->getStatusCode() : 500;
        $responseBody = $e->getResponse() ? $e->getResponse()->getBody()->getContents() : '';

        \Log::error("Amadeus API Error: [$statusCode] $responseBody");

        if ($statusCode === 429) {
            return [
                'error' => true,
                'message' => "Too many requests. Please try again later."
            ];
        }

        return [
            'error' => true,
            'message' => "Error fetching flight offers. Please try again later."
        ];
    } catch (\Exception $e) {
        \Log::error("General Error: " . $e->getMessage());

        return [
            'error' => true,
            'message' => "An unexpected error occurred while searching for flights."
        ];
    }
}








public function fetchAvailableFlights($origin, $destination, $departureDate, $passengers, $returnDate = null, $cabinClass)
{
    try {
        // Prevent invalid searches
        if ($origin === $destination) {
            return [
                'error' => true,
                'message' => "Origin and destination cannot be the same."
            ];
        }

        $accessToken = $this->getAccessToken();

        $query = [
            'originLocationCode'      => $origin,
            'destinationLocationCode' => $destination,
            'departureDate'           => date('Y-m-d', strtotime($departureDate)),
            'adults'                  => $passengers,
            'travelClass'             => strtoupper($cabinClass),
            'currencyCode'            => 'USD',
        ];

        if ($returnDate) {
            $query['returnDate'] = date('Y-m-d', strtotime($returnDate));
        }

        $response = $this->client->get("{$this->apiUrl}/v2/shopping/flight-offers", [
            'headers' => [
                'Authorization' => "Bearer {$accessToken}",
                'Content-Type'  => 'application/json',
            ],
            'query' => $query,
        ]);

        $body = json_decode($response->getBody()->getContents(), true);

        if (!isset($body['data']) || empty($body['data'])) {
            return [
                'error' => true,
                'message' => "No flights found for the selected route and class."
            ];
        }

        return $body;

    } catch (RequestException $e) {
        $statusCode = $e->getResponse() ? $e->getResponse()->getStatusCode() : 500;
        $responseBody = $e->getResponse() ? $e->getResponse()->getBody()->getContents() : '';

        \Log::error("Amadeus API Error: [$statusCode] $responseBody");

        if ($statusCode === 429) {
            return [
                'error' => true,
                'message' => "Too many requests. Please try again later."
            ];
        }

        return [
            'error' => true,
            'message' => "Error fetching flights. Please try again later."
        ];
    } catch (\Exception $e) {
        \Log::error("General Error: " . $e->getMessage());

        return [
            'error' => true,
            'message' => "An unexpected error occurred while searching for flights."
        ];
    }
}

private function formatTravelers($travelerInfo)
{
    $travelers = [];

    foreach ($travelerInfo as $index => $traveler) {
        $travelers[] = [
            'id' => (string) ($index + 1),
            'dateOfBirth' => $traveler['dob'],
            'name' => [
                'firstName' => $traveler['first_name'],
                'lastName'  => $traveler['last_name'],
            ],
            'gender' => strtoupper($traveler['gender']),
            'documents' => [
                [
                    'documentType' => 'PASSPORT',
                    'number' => $traveler['passport'],
                    'expiryDate' => $traveler['passport_expiry'],
                ],
            ],
        ];
    }

    return $travelers;
}






    // Search for available hotels
    public function searchHotels($cityCode, $checkInDate, $checkOutDate)
{
    try {
        $accessToken = $this->getAccessToken();

        // First, get the hotel IDs for the city
        $hotelResponse = $this->client->get("{$this->apiUrl}/v1/reference-data/locations/hotels/by-city", [
            'headers' => [
                'Authorization' => "Bearer $accessToken",
                'Content-Type'  => 'application/json',
            ],
            'query' => [
                'cityCode' => $cityCode,
            ],
        ]);

        $hotelData = json_decode($hotelResponse->getBody()->getContents(), true);
        if (!isset($hotelData['data']) || empty($hotelData['data'])) {
            throw new \Exception("No hotels found for city code: $cityCode");
        }

        // Extract hotel IDs
        $hotelIds = array_column($hotelData['data'], 'hotelId'); 
        $hotelIdsString = implode(',', array_slice($hotelIds, 0, 5)); // Limit to 5 to avoid request limits

        // Now, fetch hotel offers using the hotel IDs
        $response = $this->client->get("{$this->apiUrl}/v3/shopping/hotel-offers", [
            'headers' => [
                'Authorization' => "Bearer $accessToken",
                'Content-Type'  => 'application/json',
            ],
            'query' => [
                'hotelIds'    => $hotelIdsString,
                'checkInDate' => $checkInDate,
                'checkOutDate' => date('Y-m-d', strtotime($checkInDate . ' +1 day')),
                'adults'      => 1,
                'roomQuantity'=> 1,
                'currencyCode'=> 'USD',
            ],
        ]);

        $body = json_decode($response->getBody()->getContents(), true);

        if (!isset($body['data'])) {
            throw new \Exception("Invalid response from Amadeus API: No data found.");
        }

        return $body;
    } catch (RequestException $e) {
        throw new \Exception("Error fetching hotel offers: " . $e->getResponse()->getBody()->getContents());
    }
}

}
