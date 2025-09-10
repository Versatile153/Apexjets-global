<?php

namespace App\Http\Controllers;

use App\Services\HotelService;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\HotelBooking;
use Illuminate\Support\Facades\Mail;
use App\Mail\HotelQuote;
class HotelController extends Controller
{
    protected $hotelService;

   public function __construct(HotelService $hotelService)
    {
        $this->hotelService = $hotelService;
    }
   public function hotels(Request $request)
{
    try {
        $validated = $request->validate([
            'city' => 'required|string',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'guests' => 'required|integer|min:1',
            'rooms' => 'required|integer|min:1',
        ]);

        $hotels = $this->hotelService->fetchAvailableHotels(
            $validated['city'],
            $validated['check_in'],
            $validated['check_out'],
            $validated['guests'],
            $validated['rooms']
        );

        if (isset($hotels['error'])) {
            Log::error("Hotel fetch failed: " . $hotels['error']);
            return redirect()->back()->withErrors(['error' => $hotels['error']])->withInput();
        }

        // Log successful fetch for debugging
        Log::info("Hotels fetched successfully for {$validated['city']}");

        // Return the hotel results to a view with additional details
        return view('hotel.results', [
            'hotels' => $hotels,
            'city' => $validated['city'],
            'check_in' => $validated['check_in'],
            'check_out' => $validated['check_out'],
            'guests' => $validated['guests'],
            'rooms' => $validated['rooms'],
            // Optional: Extract additional data if needed (e.g., first currency as an example)
            'currency' => !empty($hotels) && !empty($hotels[0]['offers']) ? $hotels[0]['offers'][0]['price']['currency'] : 'USD',
        ])->with('success', 'Hotels found successfully!');

    } catch (\Exception $e) {
        Log::error("Hotel controller error: " . $e->getMessage());
        return redirect()->back()->withErrors(['error' => 'An unexpected error occurred: ' . $e->getMessage()]);
    }
}
    public function showForm()
    {
        return view('hotels');
    }
    
    
    
    
    public function bookHotel(Request $request)
{
    try {
        $validated = $request->validate([
            'hotel_id' => 'required|string',
            'hotel_name' => 'required|string',
            'location' => 'required|string',
            'offer_id' => 'required|string',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'guests' => 'required|integer|min:1',
            'rooms' => 'required|integer|min:1',
            'total_price' => 'required|numeric',
            'currency' => 'required|string',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'phone' => 'required|string',
        ]);

        // Create the booking record
        $booking = HotelBooking::create([
            'hotel_id' => $validated['hotel_id'],
            'hotel_name' => $validated['hotel_name'],
            'location' => $validated['location'],
            'offer_id' => $validated['offer_id'],
            'check_in' => $validated['check_in'],
            'check_out' => $validated['check_out'],
            'guests' => $validated['guests'],
            'rooms' => $validated['rooms'],
            'total_price' => $validated['total_price'],
            'currency' => $validated['currency'],
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'phone' => $validated['phone'],
            'status' => 'pending',
        ]);

        Log::info("Hotel booking created: ID {$booking->id} for {$booking->customer_email}");

        // Send quote email
      Mail::to([$booking->customer_email, 'elinesegers55@gmail.com'])
    ->send(new HotelQuote($booking));

        Log::info("Quote email sent to {$booking->customer_email}");

        return redirect()->route('contact.digital')
            ->with('success', 'Booking successful! A quote has been sent to your email.');

    } catch (\Exception $e) {
        Log::error("Hotel booking error: " . $e->getMessage() . "\nTrace: " . $e->getTraceAsString());
        return redirect()->route('booking.hotel')
            ->with('error', 'Failed to book hotel: ' . $e->getMessage())
            ->withInput();
    }
}
    
}