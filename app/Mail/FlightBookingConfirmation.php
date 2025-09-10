<?php
namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class FlightBookingConfirmation extends Mailable
{
    use SerializesModels;

    public $flightDetails;

    public function __construct($flightDetails)
    {
        $this->flightDetails = $flightDetails;
    }

    public function build()
    {
        return $this->subject('Flight Booking Confirmation')
                    ->view('emails.flight_booking_confirmation');
    }
}

