<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\HotelBooking; // Change this import

class HotelQuote extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;

    public function __construct(HotelBooking $booking) // Update type hint
    {
        $this->booking = $booking;
    }

    public function build()
    {
        return $this->subject('Your Hotel Booking Quote')
                    ->view('emails.hotel_quote')
                    ->with(['booking' => $this->booking]);
    }
}