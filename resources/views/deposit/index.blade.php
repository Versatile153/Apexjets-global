@extends('layouts.app2')

@section('content')

<div class="container" style="margin-left:2rem;">
    <h2 class="text-center mb-3">My Deposits</h2>

    <div class="row">
    @foreach($deposits as $deposit)
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-header" >
                    Deposit Details
                </div>
                <div class="card-body">
                    <h5 class="card-title">Amount: N{{ number_format($deposit->amount, 2) }}</h5>
                    <p class="card-text" style="font-size: 15px;"><strong>Payment Method:</strong> {{ ucfirst($deposit->payment_method) }}</p>
                    <p class="card-text" style="font-size: 15px;"><strong>Status:</strong> {{ ucfirst($deposit->status) }}</p>
                    <p class="card-text" style="font-size: 15px;"><strong>Date:</strong> {{ $deposit->created_at->format('F j, Y, g:i a') }}</p> <!-- Date added -->

                    <!-- Action buttons can go here -->
                    <!--<div class="d-flex justify-content-between">-->
                    <!--    <a href="#" class="btn btn-primary btn-sm">View</a>-->
                    <!--    <a href="#" class="btn btn-warning btn-sm">Update</a>-->
                    <!--</div>-->
                </div>
            </div>
        </div>
    @endforeach
</div>


    <!-- If no deposits -->
    @if($deposits->isEmpty())
        <div class="alert alert-info mt-4" role="alert">
            No deposits found.
        </div>
    @endif
</div>

@endsection
