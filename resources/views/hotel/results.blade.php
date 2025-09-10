@extends('layouts.app')

@section('content')
    <style>
      .hotel-container {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
}

.hotel-card {
    position: relative;
    width: 100%;
    max-width: 500px; /* Increased width */
    height: 450px; /* Slightly increased height */
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.2);
    transition: transform 0.3s ease-in-out;
}

.hotel-card:hover {
    transform: scale(1.05);
}


        .hotel-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
        }

        .hotel-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: absolute;
            top: 0;
            left: 0;
        }

        .hotel-details {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 20px;
            color: white;
            text-align: center;
        }

        .quote-form {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 90%;
            max-width: 400px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            padding: 20px;
            border-radius: 10px;
            color: white;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.3);
            border: none;
            color: white;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.8);
        }

        .btn-quote {
            background: #34A853;
            color: white;
            width: 100%;
            border: none;
            padding: 10px;
            border-radius: 5px;
        }

        .btn-quote:hover {
            background: #2c8a47;
        }
        .quote-form {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 90%; /* Increased width */
    max-width: 450px; /* Increased maximum width */
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(8px);
    padding: 25px; /* Slightly increased padding */
    border-radius: 10px;
    color: white;
}

    </style>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            font-family: 'Arial', sans-serif;
        }
        .hotel-card {
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%; /* Ensure cards stretch to equal height */
        }
        .hotel-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }
        .offer {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            border-left: 4px solid #28a745;
        }
        .suggestion-box {
            background: #fff3e0;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        .suggestion-box:hover {
            background: #ffefd5;
        }
        .btn-primary, .btn-quote {
            background: #F26A00;
            border: none;
            border-radius: 25px;
            padding: 10px 20px;
            font-weight: bold;
            transition: background 0.3s ease;
        }
        .btn-primary:hover, .btn-quote:hover {
            background: #e65c00;
        }
        .header-section {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        .form-control {
            border-radius: 10px;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
        }
    </style>

    <div class="container mt-5 py-4">
        <div class="header-section text-center">
            <h1 class="text-success mb-3">Hotel Results for <span class="text-dark">{{ $city }}</span></h1>
            <p class="text-muted">
                <i class="fas fa-calendar-check"></i> Check-in: <strong>{{ $check_in }}</strong> | 
                <i class="fas fa-calendar-times"></i> Check-out: <strong>{{ $check_out }}</strong> | 
                <i class="fas fa-users"></i> Guests: <strong>{{ $guests }}</strong> | 
                <i class="fas fa-bed"></i> Rooms: <strong>{{ $rooms }}</strong> | 
                <i class="fas fa-money-bill"></i> Currency: <strong>{{ $currency }}</strong>
            </p>
        </div>

        @if (count($hotels) > 0)
            <div class="row g-4"> <!-- Bootstrap row with gutter -->
                @foreach ($hotels as $hotel)
                    <div class="col-md-6 col-lg-4"> <!-- 2 cards per row on md, 3 on lg -->
                        <div class="card hotel-card h-100"> <!-- Bootstrap card -->
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-8">
                                        <h3 class="card-title text-primary">{{ $hotel['hotel']['name'] }}</h3>
                                    </div>
                                    <div class="col-4 text-end">
                                        <span class="badge bg-info">ID: {{ $hotel['hotel']['hotelId'] }}</span>
                                    </div>
                                </div>
                                <p class="card-text">
                                    <i class="fas fa-map-marker-alt"></i> <strong>Location:</strong> {{ $hotel['hotel']['cityCode'] }} 
                                    (Lat: {{ $hotel['hotel']['latitude'] }}, Lon: {{ $hotel['hotel']['longitude'] }})
                                </p>
                                <p class="card-text">
                                    <i class="fas fa-check-circle"></i> <strong>Availability:</strong>
                                    <span class="badge bg-{{ $hotel['available'] ? 'success' : 'danger' }}">
                                        {{ $hotel['available'] ? 'Available' : 'Not Available' }}
                                    </span>
                                </p>

                                @if (!empty($hotel['offers']))
                                    <h4 class="mt-3"><i class="fas fa-tag"></i> Offers</h4>
                                    @foreach ($hotel['offers'] as $offer)
                                        <div class="offer">
                                            <p><strong>Offer ID:</strong> {{ $offer['id'] }}</p>
                                            <p><strong>Rate:</strong> {{ $offer['rateCode'] }} - {{ $offer['room']['description']['text'] }}</p>
                                            <p><strong>Price:</strong> {{ $offer['price']['base'] }} (Base) / 
                                                <strong>{{ $offer['price']['total'] }} (Total)</strong> {{ $offer['price']['currency'] }}</p>
                                            <p><strong>Cancellation:</strong>
                                               @if (!empty($offer['policies']['cancellations']) && isset($offer['policies']['cancellations'][0]['deadline']))
    Deadline: {{ $offer['policies']['cancellations'][0]['deadline'] }},
    Amount: {{ $offer['policies']['cancellations'][0]['amount'] ?? 'N/A' }}
@else
    Non-refundable
@endif

                                            </p>
                                            <p><strong>Room:</strong> {{ $offer['room']['typeEstimated']['bedType'] ?? 'N/A' }} 
                                                ({{ $offer['room']['typeEstimated']['beds'] ?? 'N/A' }} beds)</p>

                                            <!-- Booking Form -->
                                            <form action="{{ route('hotels.book') }}" method="POST" class="quote-form">
                                                @csrf
                                                <input type="hidden" name="hotel_id" value="{{ $hotel['hotel']['hotelId'] }}">
                                                <input type="hidden" name="hotel_name" value="{{ $hotel['hotel']['name'] }}">
                                                <input type="hidden" name="location" value="{{ $hotel['hotel']['cityCode'] }}">
                                                <input type="hidden" name="offer_id" value="{{ $offer['id'] }}">
                                                <input type="hidden" name="check_in" value="{{ $check_in }}">
                                                <input type="hidden" name="check_out" value="{{ $check_out }}">
                                                <input type="hidden" name="guests" value="{{ $guests }}">
                                                <input type="hidden" name="rooms" value="{{ $rooms }}">
                                                <input type="hidden" name="total_price" value="{{ $offer['price']['total'] }}">
                                                <input type="hidden" name="currency" value="{{ $offer['price']['currency'] }}">

                                                <div class="row g-2">
                                                    <div class="col-md-4">
                                                        <input type="text" name="customer_name" class="form-control" placeholder="Your Name" value="{{ old('name') }}" required>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <input type="email" name="customer_email" class="form-control" placeholder="Your Email" value="{{ old('email') }}" required>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <input type="tel" name="phone" class="form-control" placeholder="Your Phone" value="{{ old('phone') }}" required>
                                                    </div>
                                                </div>
                                                <button type="submit" class="btn btn-quote mt-2"><i class="fas fa-hotel"></i> Get Quote</button>
                                            </form>
                                        </div>
                                    @endforeach
                                @else
                                    <p class="card-text text-muted"><i class="fas fa-exclamation-circle"></i> No offers available.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-warning text-center">
                <i class="fas fa-exclamation-triangle"></i> No hotels found for your search criteria.
            </div>
        @endif

        <div class="suggestion-box mt-5 text-center">
            <h4><i class="fas fa-lightbulb"></i> Explore More Options</h4>
            <p class="text-muted">Try these city codes or hotels for better results:</p>
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <ul class="list-unstyled">
                        <li><strong>MAD (Madrid)</strong> - "ARMADALC", "ARMADATO"</li>
                        <li><strong>BCN (Barcelona)</strong> - "BCNRIU"</li>
                        <li><strong>PAR (Paris)</strong> - "PARHIL"</li>
                        <li><strong>LON (London)</strong> - "LONHIL"</li>
                        <li><strong>NYC (New York)</strong> - "NYCGRAN"</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <ul class="list-unstyled">
                        <li><strong>ROM (Rome)</strong> - "ROMHIL"</li>
                        <li><strong>BER (Berlin)</strong> - "BERMERC"</li>
                        <li><strong>LOS (LA)</strong> - "LOSHIL"</li>
                        <li><strong>SFO (SF)</strong> - "SFOMAR"</li>
                        <li><strong>SYD (Sydney)</strong> - "SYDHEA"</li>
                    </ul>
                </div>
            </div>
            <a href="/booking/hotel" class="btn btn-primary mt-3"><i class="fas fa-search"></i> Search Again</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: '{{ session('success') }}',
                    confirmButtonColor: '#F26A00',
                });
            @endif
            @if (session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: '{{ session('error') }}',
                    confirmButtonColor: '#d33',
                });
            @endif
        });
    </script>

@endsection
