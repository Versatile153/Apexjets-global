<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class FlightService
{
    private $apiUrl;
    private $clientId;
    private $clientSecret;

    public function __construct()
    {
        $this->apiUrl = 'https://test.api.amadeus.com'; // Amadeus API Base URL
        $this->clientId = env('FLIGHT_API_KEY');
        $this->clientSecret = env('FLIGHT_API_SECRET');
    }

    // Get Amadeus API Access Token (Cached for 28 minutes)
    public function getAmadeusToken()
    {
        return Cache::remember('amadeus_access_token', 28 * 60, function () {
            $response = Http::asForm()->post("{$this->apiUrl}/v1/security/oauth2/token", [
                'grant_type'    => 'client_credentials',
                'client_id'     => $this->clientId,
                'client_secret' => $this->clientSecret,
            ]);

            if ($response->failed()) {
                return null; // Handle errors properly
            }

            return $response->json()['access_token'];
        });
    }

    // Search Flights with a Valid Token
    public function searchFlights($departure, $destination, $date)
    {
        $accessToken = $this->getAmadeusToken();

        if (!$accessToken) {
            return ['error' => 'Failed to obtain access token'];
        }

        $response = Http::withToken($accessToken)->get("{$this->apiUrl}/v2/shopping/flight-offers", [
            'originLocationCode' => $departure,
            'destinationLocationCode' => $destination,
            'departureDate' => $date,
            'adults' => 1,
            'currencyCode' => 'USD',
            'max' => 5, // Limit results
        ]);

        return $response->json();
    }
}
