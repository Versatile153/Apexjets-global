<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HotelBooking extends Model
{
    use HasFactory;

    protected $fillable = [
        'hotel_id',
        'hotel_name',
        'location',
        'offer_id',
        'check_in',
        'check_out',
        'guests',
        'rooms',
        'total_price',
        'currency',
        'customer_name',
        'customer_email',
        'phone',
        'status',
    ];
}