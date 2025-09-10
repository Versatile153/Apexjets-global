<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Deposit;
use App\Models\Withdrawal;
use Auth;
use Session;
use SweetAlert;

class WithdrawalController extends Controller
{
    // Show the withdrawal request form
    public function showForm()
    {
         $profile = Auth::user()->profile;
        return view('withdrawal.withdrawal', compact('profile'));
    }

    // Handle the withdrawal request submission
    public function submitWithdrawalRequest(Request $request)
    {
        // Validate the form inputs
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'account_number' => 'required|string',
            'bank_name' => 'required|string',
            'account_name' => 'required|string',
        ]);

        // Get the user's approved deposits
        $approvedDeposits = Deposit::where('user_id', Auth::id())
            ->where('status', 'approved')
            ->sum('amount');
        
        // Ensure the user has enough balance and maintain at least ₦500
        $requestedAmount = $request->amount;
        if ($approvedDeposits - $requestedAmount < 500) {
            // Show a SweetAlert error if not enough funds
            return redirect()->back()->with('error', 'You must maintain at least ₦500 after withdrawal!');
        }

        // Create the withdrawal record
        $withdrawal = Withdrawal::create([
            'user_id' => Auth::id(),
            'amount' => $requestedAmount,
            'account_number' => $request->account_number,
            'bank_name' => $request->bank_name,
            'account_name' => $request->account_name,
            'status' => 'pending', // Initially pending
        ]);

        // Deduct the amount from the approved deposits
        Deposit::where('user_id', Auth::id())
            ->where('status', 'approved')
            ->decrement('amount', $requestedAmount);

        // Show a success alert
        return redirect()->route('home')->with('success', 'Withdrawal request submitted successfully!');
    }
}
