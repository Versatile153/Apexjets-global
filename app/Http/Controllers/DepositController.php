<?php

// app/Http/Controllers/DepositController.php

namespace App\Http\Controllers;

use App\Models\Deposit;
use App\Models\DepositProof;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Mail\DepositNotification;
use Illuminate\Support\Facades\Mail;

class DepositController extends Controller
{
    // Show the deposit form
    public function create()
    {
         $profile = Auth::user()->profile;
        return view('deposit.create',compact('profile'));
      
    }


public function proof()
    {
         $profile = Auth::user()->profile;
        return view('deposit.proof',compact('profile'));
      
    }
 public function index()
{
    // Fetch the logged-in user's profile
    $profile = Auth::user()->profile;

    // Fetch the deposits associated with the logged-in user
    $deposits = Auth::user()->deposits()->latest()->get();  // Fetch most recent deposits


    // Return the view with both the profile and deposits
    return view('deposit.index', compact('profile', 'deposits'));
}

    // Store the deposit data
   public function store(Request $request)
{
    $request->validate([
        'amount' => 'required|numeric|min:1',
        'payment_method' => 'required|string',
    ]);

    // Create the deposit entry
    $deposit = Deposit::create([
        'user_id' => Auth::id(),
        'amount' => $request->amount,
        'payment_method' => $request->payment_method,
    ]);

    // Send email to the user
    Mail::to(Auth::user()->email)->send(new DepositNotification($deposit));

    // Store data in session to pass to the next route
    session()->flash('deposit_data', [
        'amount' => $request->amount,
        'payment_method' => $request->payment_method
    ]);

    return redirect()->route('deposit.proof')->with('success', 'Deposit created successfully!');
}










 public function prove(Request $request) {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|string',
            'payment_proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        // Store the uploaded file
        $filePath = $request->file('payment_proof')->store('payment_proofs', 'public');

        // Save to database
        DepositProof::create([
            'user_id' => Auth::id(),
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'proof' => $filePath,
        ]);

        return redirect()->back()->with('success', 'Payment proof submitted successfully!, Wait for confirmation');
    }

}
