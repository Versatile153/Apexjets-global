@extends('layouts.app')

@section('content')
<style>
    /* Background video styling */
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

    /* Flight card styling */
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
.btn-custom {
    background: linear-gradient(45deg, #ff9f00, #ff3b3b);
    border: none;
    color: white;
    padding: 10px 20px;
    border-radius: 10px;
    transition: 0.3s;
    width: 100%; /* Full width on all screen sizes */
}


    .btn-custom:hover {
        background: linear-gradient(45deg, #ff3b3b, #ff9f00);
    }
    .video-container {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: -1;
    overflow: hidden;
}

.video-container iframe {
    position: absolute;
    top: 50%;
    left: 50%;
    width: 100vw;
    height: 56.25vw; /* Aspect ratio of 16:9 */
    min-height: 100vh;
    min-width: 177.78vh;
    transform: translate(-50%, -50%);
    pointer-events: none;
}

</style>

<!-- Background Video -->
<div class="video-container">
  <iframe width="853" height="480" 
   src="https://www.youtube.com/embed/mIasrk7c1uE?autoplay=1&mute=1&loop=1&playlist=mIasrk7c1uE" 
   title="Phenom 300 is World's Best-Selling Light Jet for 12 Years | Embraer Executive Jets" 
   frameborder="0" 
   allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
   referrerpolicy="strict-origin-when-cross-origin" 
   allowfullscreen>
</iframe>
</div>
<div class="container mt-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold display-4 text-white">✈️ Find Your Perfect Flight</h1>
        <p class="text-light fs-5">Book affordable flights with ease and travel with confidence.</p>
    </div>

    <!-- Success Message -->
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Featured Flights Section -->
    <h2 class="text-center text-white mb-4">🌍 Available Flights</h2>
    <div class="row">
        
        @if (isset($flights['data']) && is_array($flights['data']) && count($flights['data']) > 0)
            @foreach ($flights['data'] as $flight)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card flight-card shadow-lg border-0" style="height: 450px;">
                        <img src="https://apexjet.aero/wp-content/uploads/2019/11/N411BL-King-Air-200.jpg" class="card-img-top" alt="Flight Image">
                        <div class="flight-overlay p-4" style="height: 100%; display: flex; flex-direction: column; justify-content: space-between;">
                            <h5 class="card-title mb-3">{{ $flight['itineraries'][0]['segments'][0]['carrierCode'] ?? 'Unknown Airline' }}</h5>
                            <div class="row mb-3">
                                <div class="col-6">
                                    <p><strong>Departure:</strong> {{ $flight['itineraries'][0]['segments'][0]['departure']['iataCode'] ?? 'N/A' }}</p>
                                </div>
                                <div class="col-6">
                                    <p><strong>Arrival:</strong> {{ $flight['itineraries'][0]['segments'][0]['arrival']['iataCode'] ?? 'N/A' }}</p>
                                </div>
                            </div>

                            <!-- Form for booking -->
                            <form method="POST" action="/book-flight/charter">
                                @csrf
                                <!-- Hidden Fields with Flight Details -->
                                <input type="hidden" name="flight_carrier" value="{{ $flight['itineraries'][0]['segments'][0]['carrierCode'] ?? 'Unknown Airline' }}">
                                <input type="hidden" name="departure_code" value="{{ $flight['itineraries'][0]['segments'][0]['departure']['iataCode'] ?? 'N/A' }}">
                                <input type="hidden" name="arrival_code" value="{{ $flight['itineraries'][0]['segments'][0]['arrival']['iataCode'] ?? 'N/A' }}">
                                <input type="hidden" name="price" value="{{ $flight['price']['total'] ?? 'N/A' }}">

                                <!-- Customer Name -->
                                <div class="form-group">
                                    <label for="name" class="font-weight-bold">Full Name</label>
                                    <input type="text" style="background:#ABA081;" name="name" id="name" class="form-control" required maxlength="100" 
                                        pattern="[A-Za-z\s]{3,100}" title="Name must be between 3 and 100 characters and contain only letters and spaces">
                                </div>

                                <!-- Additional User Information -->
                                <div class="form-group">
                                    <label for="email" class="font-weight-bold">Email</label>
                                    <input type="email" style="background:#ABA081;" name="email" id="email" class="form-control" required>
                                </div>

                                <div class="form-group">
                                    <label for="phone" class="font-weight-bold">Phone Number</label>
                                    <input type="tel" style="background:#ABA081;" name="phone" id="phone" class="form-control" required
                                        pattern="^\+?\d{1,4}[\s\-]?\(?\d{1,4}\)?[\s\-]?\d{1,4}[\s\-]?\d{1,4}$" 
                                        title="Phone number should be in a valid international format (e.g., +123 456 7890)">
                                </div>

                                <button type="submit" class="btn btn-custom mt-3 btn-block">Book Now</button>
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


</div>
@endsection