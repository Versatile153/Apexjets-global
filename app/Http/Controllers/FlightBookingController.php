<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\FlightQuoteMail;
use App\Models\FlightBooking; // Assuming you have a model for saving booking

class FlightBookingController extends Controller
{
    // Method to store flight booking
    public function store(Request $request)
    {
        // Validate the form inputs
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:15',
            'flight_carrier' => 'required|string',
            'departure_code' => 'required|string',
            'arrival_code' => 'required|string',
            'price' => 'required|string',
        ]);

        // Save the booking data into the database
        $booking = FlightBooking::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'flight_carrier' => $validated['flight_carrier'],
            'departure_code' => $validated['departure_code'],
            'arrival_code' => $validated['arrival_code'],
            'price' => $validated['price'],
        ]);

        // Send the email with the flight quote
        Mail::to($validated['email'])->send(new FlightQuoteMail($booking));

        // Redirect to the success page with a message
        return redirect()->route('flights.success')->with('success', 'Your booking was successful! A confirmation email has been sent.');
    }

    // Show booking success confirmation page
    public function confirmation()
    {
        return view('booking.success');
    }
}
