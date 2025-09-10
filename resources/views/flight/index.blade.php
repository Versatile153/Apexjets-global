@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="text-center text-primary mb-4">Flight Search Results</h1>

    @if(isset($error))
        <div class="alert alert-danger">
            {{ $error }}
        </div>
    @elseif(isset($flights['data']) && count($flights['data']) > 0)
        <div class="row">
            @foreach ($flights['data'] as $flight)
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <div class="card shadow-lg border-0 rounded p-3 hover-zoom">
                        <div class="card-body">
                            <h5 class="card-title text-dark">
                                Flight from {{ $flight['itineraries'][0]['segments'][0]['departure']['iataCode'] }} 
                                to {{ $flight['itineraries'][0]['segments'][count($flight['itineraries'][0]['segments']) - 1]['arrival']['iataCode'] }}
                            </h5>
                            <p class="card-text text-muted">
                                <strong>Departure:</strong> {{ $flight['itineraries'][0]['segments'][0]['departure']['at'] }}<br>
                                <strong>Arrival:</strong> {{ $flight['itineraries'][0]['segments'][count($flight['itineraries'][0]['segments']) - 1]['arrival']['at'] }}<br>
                                <strong>Price:</strong> {{ $flight['price']['total'] }} {{ $flight['price']['currency'] }}
                            </p>
                            <a href="{{ route('bookFlightPage', ['flight_id' => $flight['id']]) }}" class="btn btn-primary btn-block btn-lg">Book Now</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-warning text-center">
            No flights found for your search criteria.
        </div>
    @endif
</div>

@endsection

@push('styles')
<style>
    /* Hover effect for the cards */
    .hover-zoom:hover {
        transform: scale(1.05);
        transition: all 0.3s ease-in-out;
    }

    /* Card shadows and smooth transitions */
    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
    }

    /* Enhanced button styles */
    .btn-primary {
        background-color: #007bff;
        border: none;
        font-size: 18px;
        font-weight: 600;
        transition: background-color 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #0056b3;
    }

    /* Ensure proper spacing */
    .card-body {
        padding: 1.5rem;
    }
    
    /* Title customization */
    .card-title {
        font-size: 18px;
        font-weight: 600;
    }
</style>
@endpush
