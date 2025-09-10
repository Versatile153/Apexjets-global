<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BookingConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;

    /**
     * Create a new message instance.
     */
    public function __construct($booking)
    {
        $this->booking = $booking;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->from('support@apexjets.org', 'Apex Jets')
                    ->subject('Flight Request Confirmation - Mercury Jets')
                    ->view('emails.booking_confirmation')
                    ->with([
                        'booking' => $this->booking
                    ]);
    }
}

