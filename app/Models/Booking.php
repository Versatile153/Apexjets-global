<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name', 'customer_email', 'phone', // Add phone
        'hotel_id', 'hotel_name', 'offer_id',
        'check_in', 'check_out', 'guests', 'rooms',
        'total_price', 'currency',
    ];
}