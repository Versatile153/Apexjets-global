<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Deposit;
use App\Models\Withdrawal;;
use App\Models\HotelBooking;
use App\Models\FlightBooking;
use App\Models\FlightQuote;
use Illuminate\Support\Facades\Auth;
class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
   public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
  public function index()
{
    $hotelBookings = HotelBooking::all();
        $flightBookings = FlightBooking::all();
        $flightQuotes = FlightQuote::all();

        return view('home', [
            'hotelBookings' => $hotelBookings,
            'flightBookings' => $flightBookings,
            'flightQuotes' => $flightQuotes,
        ]);

    // Pass the profile, total approved/deposits and withdrawals, and total pending deposits/withdrawals to the view
    return view('home', compact('profile', 'totalApprovedDeposit', 'totalPendingDeposit', 'totalApprovedWithdrawal', 'totalPendingWithdrawal'));
}

}
