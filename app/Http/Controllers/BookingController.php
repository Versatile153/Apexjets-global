<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Mail;
use App\Services\AmadeusService;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Mail\BookingConfirmationMail;
use Illuminate\Support\Facades\Log;
class BookingController extends Controller
{
    protected $amadeusService;

    public function __construct(AmadeusService $amadeusService)
    {
        $this->amadeusService = $amadeusService;
    }

    public function showSearchForm()
    {
        return view('booking.search');  // A view for the search form
    }
    
    
     public function hotel()
    {
        return view('booking.hotel');  // A view for the search form
    }
    
    public function bookingnew()
{
    // Retrieve the flight details from the session
    $flights = session('flights');

    // If no flight data is found in the session, you can redirect back with an error message
    if (!$flights) {
        return redirect()->route('booking.search')->with('error', 'No flight data found. Please perform a new search.');
    }

    // Pass the flight data to the view
    return view('booking.results', compact('flights'));
}

     
     public function flightform()
    {
        return view('booking.flight');  // A view for the search form
    }
public function search(Request $request)
{
    // Validate the form inputs
    $validated = $request->validate([
        'origin'         => 'required|string',
        'destination'    => 'required|string|different:origin',
        'departure_date' => 'required|date|after:today',
        'return_date'    => 'nullable|date|after:departure_date',
        'passengers'     => 'required|integer|min:1',
        'aircraft_type'  => 'nullable|string',
    ]);

    // Get the flight data using the Amadeus service
    $flights = $this->amadeusService->searchFlights(
        $validated['origin'],
        $validated['destination'],
        $validated['departure_date'],
        $validated['passengers'],
        $validated['return_date'] ?? null,
        $validated['aircraft_type'] ?? null
    );

    // Store the flight data in the session
    session(['flights' => $flights]);

    // Redirect to the results page with a success message
    return redirect()->route('booking.results');
}










  public function comeback()
    {
        return view('booking.comeback');  // A view for the search form
    }


public function storebookings(Request $request)
{
    $validated = $request->validate([
        'origin'         => 'required|string',
        'destination'    => 'required|string|different:origin',
        'departure_date' => 'required|date|after:today',
        'return_date'    => 'nullable|date|after:departure_date',
        'passengers'     => 'required|integer|min:1',
        'cabin_class'    => 'required|string|in:ECONOMY,BUSINESS,FIRST,PREMIUM_ECONOMY',
    ]);

    try {
        // Fetch available flights using Amadeus API
        $flights = $this->amadeusService->fetchAvailableFlights(
            $validated['origin'],
            $validated['destination'],
            $validated['departure_date'],
            $validated['passengers'],
            $validated['return_date'] ?? null,
            $validated['cabin_class']
        );

        return view('booking.comeback', compact('flights', 'validated'));

    } catch (\Exception $e) {
        return back()->withErrors(['error' => 'Failed to fetch flights: ' . $e->getMessage()]);
    }
}












    

public function user()
{
    return view('booking.user');
}
   
}
