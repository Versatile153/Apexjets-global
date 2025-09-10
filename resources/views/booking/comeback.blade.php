@extends('layouts.app')

@section('content')
<style>
    .video-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        z-index: -1;
        filter: brightness(0.5);
    }

    .flight-card {
        position: relative;
        border-radius: 15px;
        overflow: hidden;
        transition: transform 0.3s ease-in-out;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .flight-card:hover {
        transform: translateY(-5px);
    }

    .flight-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to bottom, rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.9));
        color: white;
        padding: 20px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
    }

    .flight-card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .form-group {
        margin-bottom: 10px;
    }
</style>

<div class="container mt-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold display-4 text-dark">✈️ Flight Search Results</h1>
        <p class="text-dark fs-5">Explore available flights and book your ticket now.</p>
    </div>

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <h2 class="text-center text-white mb-4">🌍 Available Flights</h2>

    <div class="row">
        @if (isset($flights['data']) && is_array($flights['data']) && count($flights['data']) > 0)
            @foreach ($flights['data'] as $flight)
                @php
                    $carrier = $flight['itineraries'][0]['segments'][0]['carrierCode'] ?? 'Unknown Airline';
                    $departureCode = $flight['itineraries'][0]['segments'][0]['departure']['iataCode'] ?? 'N/A';
                    $arrivalCode = $flight['itineraries'][0]['segments'][0]['arrival']['iataCode'] ?? 'N/A';
                    $price = $flight['price']['total'] ?? 'N/A';

                    // Sample mapping for IATA codes (replace with actual database query)
                    $iataMap = [
                        'JFK' => 'John F. Kennedy International Airport (New York)',
                        'LAX' => 'Los Angeles International Airport',
                        'LHR' => 'London Heathrow Airport',
                        'CDG' => 'Charles de Gaulle Airport (Paris)',
                        'DXB' => 'Dubai International Airport'
                    ];
                    $departureLocation = $iataMap[$departureCode] ?? $departureCode;
                    $arrivalLocation = $iataMap[$arrivalCode] ?? $arrivalCode;
                @endphp

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card flight-card shadow-lg border-0" style="height: 600px;">
                        <img src="https://apexjet.aero/wp-content/uploads/2019/11/N411BL-King-Air-200.jpg" class="card-img-top" alt="Flight Image">
                        <div class="flight-overlay p-4">
                            <h5 class="card-title">{{ $carrier }}</h5>
                            <p><strong>Departure:</strong> {{ $departureLocation }}</p>
                            <p><strong>Arrival:</strong> {{ $arrivalLocation }}</p>
                            <p><strong>Price:</strong> ${{ $price }}</p>

                            <form action="/book-flight" method="POST" class="mt-3">
                                @csrf

                                {{-- Hidden inputs to pass flight details --}}
                                <input type="hidden" name="carrier" value="{{ $carrier }}">
                                <input type="hidden" name="departure" value="{{ $departureLocation }}">
                                <input type="hidden" name="arrival" value="{{ $arrivalLocation }}">
                                <input type="hidden" name="price" value="{{ $price }}">

                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label class="text-white">Full Name</label>
                                            <input type="text" style="background:#A99E80;" name="full_name" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label class="text-white">Email</label>
                                            <input style="background:#A99E80;" type="email" name="email" class="form-control" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label class="text-white">Phone Number</label>
                                            <input style="background:#A99E80;" type="text" name="phone" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label class="text-white">Passport Number</label>
                                            <input style="background:#A99E80;" type="text" name="passport_number" class="form-control" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mb-3">
                                    <label class="text-white">Number of Travelers</label>
                                    <input type="number" style="background:#A99E80;" name="num_travelers" class="form-control" min="1" required>
                                </div>

                                <button type="submit" class="btn btn-sm w-100" style="background:#F26A00;color:white;">Book Flight</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="text-center text-white w-100">
                <h3>No flights found. Try another search.</h3>
            </div>
        @endif
    </div>
</div>

@endsection
