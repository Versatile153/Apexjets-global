<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Mail;
use App\Mail\FlightBookingConfirmation;
use App\Services\FlightService;
use App\Mail\FlightQuoteMail;
use App\Mail\BookingConfirmationMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Models\FlightQuote;
use App\Models\FlightBooking;
class FlightController extends Controller
{
    
    
    
  public function bookFlight(Request $request)
    {
        try {
            // Validate the request input
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:20',
                'flight_carrier' => 'required|string',
                'departure_code' => 'required|string',
                'arrival_code' => 'required|string',
                'price' => 'required|string',
            ]);

            // Create the flight booking record
            $flightBooking = FlightBooking::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'flight_carrier' => $validated['flight_carrier'],
                'departure_code' => $validated['departure_code'],
                'arrival_code' => $validated['arrival_code'],
                'price' => $validated['price'],
                'status' => 'pending', // Default status
            ]);

            Log::info("Flight booking saved: ID {$flightBooking->id} for {$flightBooking->email}");

            // Prepare flight details for email (using validated data)
            $flightDetails = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'flight_carrier' => $validated['flight_carrier'],
                'departure_code' => $validated['departure_code'],
                'arrival_code' => $validated['arrival_code'],
                'price' => $validated['price'],
            ];

            // Send flight booking confirmation email to the customer
            Mail::to($flightDetails['email'])->send(new FlightBookingConfirmation($flightDetails));
            Log::info("Flight booking confirmation sent to {$flightDetails['email']}");

            // Send notification email to support
            Mail::to('elinesegers55@gmail.com')->send(new FlightBookingConfirmation($flightDetails));
            Log::info("Flight booking notification sent to elinesegers55@gmail.com");

            // Redirect with success message
            return redirect()->route('contact.digital')
                ->with('success', 'Your flight booking confirmation has been sent to your email, and our support team has been notified.');

        } catch (\Exception $e) {
            Log::error("Flight booking error: " . $e->getMessage() . "\nTrace: " . $e->getTraceAsString());
            return redirect()->route('contact.digital')
                ->with('error', 'Failed to book flight: ' . $e->getMessage())
                ->withInput();
        }
    }


public function sendFlightQuote(Request $request)
    {
        try {
            // Validate form input
            $validated = $request->validate([
                'full_name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:20',
                'passport_number' => 'required|string|max:50',
                'num_travelers' => 'required|integer|min:1',
                'carrier' => 'required|string',
                'departure' => 'required|string',
                'arrival' => 'required|string',
                'price' => 'required|string',
            ]);

            // Create the flight quote record
            $flightQuote = FlightQuote::create([
                'full_name' => $validated['full_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'passport_number' => $validated['passport_number'],
                'num_travelers' => $validated['num_travelers'],
                'carrier' => $validated['carrier'],
                'departure' => $validated['departure'],
                'arrival' => $validated['arrival'],
                'price' => $validated['price'],
                'status' => 'pending', // Default status
            ]);

            Log::info("Flight quote created: ID {$flightQuote->id} for {$flightQuote->email}");

            // Send email to the customer
            Mail::to($flightQuote->email)->send(new FlightQuoteMail($validated));
            Log::info("Flight quote email sent to {$flightQuote->email}");

            // Send notification email to support
            Mail::to('elinesegers55@gmail.com')->send(new FlightQuoteMail($validated));
            Log::info("Flight quote notification sent to supports@apexjets.org");

            // Redirect with success message
            return redirect()->route('contact.digital')
                ->with('success', 'Your flight quote has been sent to your email, and our support team has been notified.');

        } catch (\Exception $e) {
            Log::error("Flight quote error: " . $e->getMessage() . "\nTrace: " . $e->getTraceAsString());
            return redirect()->route('contact.digital')
                ->with('error', 'Failed to process flight quote: ' . $e->getMessage())
                ->withInput();
        }
    }
    
    
    
    
    
    
    
    
    
    
    
    
public function store(Request $request)
{
    
    // Log the request data for debugging
    Log::info('Received Booking Data:', $request->all());

    // Validate the request
    $request->validate([
        'customer_name' => 'required|string|max:255',
        'customer_email' => 'required|email|max:255',
        'customer_phone' => 'required|string|max:20',
        'flight_id' => 'required|integer',
        'origin' => 'required|string|max:255',
        'destination' => 'required|string|max:255',
        'departure_date' => 'required|date',
    ]);

    // Map the form data to match the model's field names
    $booking = Booking::create([
        'name' => $request->customer_name,
        'email' => $request->customer_email,
        'phone' => $request->customer_phone,
        'flight_id' => $request->flight_id,
        'origin' => $request->origin,
        'destination' => $request->destination,
        'departure_date' => $request->departure_date,
    ]);

     if ($booking) {
        Log::info('Booking saved successfully:', $booking->toArray());
 Mail::to($booking->email)->send(new BookingConfirmationMail($booking));
        // Redirect to bookings.user route
        return redirect()->route('bookings.user')->with('success', 'Booking inquiry submitted successfully!');
    } else {
        Log::error('Booking failed to save');
        return redirect()->route('bookings.user')->with('error', 'Something went wrong, please try again.');
    }
}

}

