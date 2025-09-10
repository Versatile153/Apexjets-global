<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HotelBooking;
use App\Models\FlightBooking;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Ensure user is logged in
        $this->middleware('admin'); // Ensure user is an admin
    }

    public function dashboard()
    {
        $hotelBookings = HotelBooking::all();
        $flightBookings = FlightBooking::all();

        return view('admin.dashboard', [
            'hotelBookings' => $hotelBookings,
            'flightBookings' => $flightBookings,
        ]);
    }
}