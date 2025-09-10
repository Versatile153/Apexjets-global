<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlightQuote extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'passport_number',
        'num_travelers',
        'carrier',
        'departure',
        'arrival',
        'price',
        'status',
    ];
}