@extends('layouts.app')

@section('content')


    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <style>
     
        .video-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }

        .video-background iframe {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 100vw;
            height: 100vh;
            transform: translate(-50%, -50%);
            pointer-events: none;
        }

        .form-container {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
            max-width: 600px;
            margin: auto;
        }

        .form-container h2 {
            text-align: center;
            color: white;
            font-weight: bold;
        }

        .form-container p {
            text-align: center;
            color: white;
            font-size: 14px;
            margin-bottom: 20px;
        }
    </style>


    <!-- Background Video -->
    <div class="video-background">
<!--  <iframe width="853" height="480" -->
<!--        src="https://www.youtube.com/embed/ZrodDBJdGuo?autoplay=1&loop=1&playlist=ZrodDBJdGuo&mute=1" -->
<!--        title="Nuclear-Powered Sky Hotel" -->
<!--        frameborder="0" -->
<!--        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" -->
<!--        referrerpolicy="strict-origin-when-cross-origin" -->
<!--        allowfullscreen>-->
<!--</iframe>-->


    </div>

    <div class="container vh-100 d-flex justify-content-center align-items-center">
        <div class="form-container">
            <h2>Find Your Perfect Stay</h2>
            <p>Search for hotels in your favorite cities and enjoy a seamless booking experience.</p>

           <form action="/fetch-hotels" method="POST">
    @csrf

    <div class="mb-3">
        <label for="hotel_city" class="form-label text-white">Destination City</label>
        <div class="input-group">
            <span class="input-group-text bg-white border-0 shadow-sm"><i class="fas fa-city text-primary"></i></span>
            <input type="text" class="form-control border-0 shadow-sm @error('hotel_city') is-invalid @enderror" 
                   id="hotel_city" name="hotel_city" required 
                   placeholder="Enter city name (e.g., New York)" 
                   onkeyup="suggestCities()" autocomplete="off" value="{{ old('hotel_city') }}">
            @error('hotel_city')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="row g-3">
        <div class="col-6">
            <label for="check_in_date" class="form-label text-white">Check-in Date</label>
            <input type="date" class="form-control border-0 shadow-sm @error('check_in_date') is-invalid @enderror" 
                   id="check_in_date" name="check_in_date" required 
                   min="{{ now()->format('Y-m-d') }}" 
                   value="{{ old('check_in_date') }}">
            @error('check_in_date')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-6">
            <label for="check_out_date" class="form-label text-white">Check-out Date</label>
            <input type="date" class="form-control border-0 shadow-sm @error('check_out_date') is-invalid @enderror" 
                   id="check_out_date" name="check_out_date" required 
                   min="{{ now()->addDay()->format('Y-m-d') }}" 
                   value="{{ old('check_out_date') }}">
            @error('check_out_date')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="row g-3 mt-3">
        <div class="col-6">
            <label for="passengers" class="form-label text-white">Number of Guests</label>
            <input type="number" class="form-control border-0 shadow-sm @error('passengers') is-invalid @enderror" 
                   id="passengers" name="passengers" required min="1" 
                   value="{{ old('passengers', 1) }}">
            @error('passengers')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-6">
            <label for="room_quantity" class="form-label text-white">Number of Rooms</label>
            <input type="number" class="form-control border-0 shadow-sm @error('room_quantity') is-invalid @enderror" 
                   id="room_quantity" name="room_quantity" min="1" 
                   value="{{ old('room_quantity', 1) }}">
            @error('room_quantity')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="mb-3 mt-3">
        <label for="special_requests" class="form-label text-white">Special Requests</label>
        <textarea class="form-control border-0 shadow-sm @error('special_requests') is-invalid @enderror" 
                  id="special_requests" name="special_requests" rows="3" 
                  placeholder="E.g., King-size bed, Late check-in, Ocean view">{{ old('special_requests') }}</textarea>
        @error('special_requests')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="text-center">
        <button type="submit" class="btn w-100 shadow" style="background: #F26A00; color:white; font-weight:bold; border-radius:30px; padding:10px 20px;">
            <i class="fas fa-search"></i> Search Hotels
        </button>
    </div>
</form>

        </div>
    </div>



<script>
    // List of cities (you can add more)
    const cities = [
        "New York", "Los Angeles", "Chicago", "Houston", "Miami",
        "San Francisco", "London", "Paris", "Berlin", "Dubai",
        "Tokyo", "Beijing", "Rome", "Madrid", "Sydney", "Toronto",
        "Mexico City", "Moscow", "Rio de Janeiro", "Johannesburg"
    ];

    function suggestCities() {
        let input = document.getElementById('hotel_city');
        let filter = input.value.toLowerCase();
        let suggestionBox = document.getElementById('suggestions');

        // Clear previous suggestions
        suggestionBox.innerHTML = "";

        if (filter) {
            let filteredCities = cities.filter(city => city.toLowerCase().startsWith(filter));

            filteredCities.forEach(city => {
                let div = document.createElement("div");
                div.classList.add("suggestion");
                div.innerHTML = city;

                // On click, set input value to selected city
                div.onclick = function() {
                    input.value = city;
                    suggestionBox.innerHTML = ""; // Hide suggestions after selection
                };

                suggestionBox.appendChild(div);
            });
        }
    }
</script>

<style>
    .suggestion-box {
        position: absolute;
        background: white;
        border: 1px solid #ddd;
        width: 100%;
        max-height: 150px;
        overflow-y: auto;
        z-index: 1000;
    }
    .suggestion {
        padding: 8px;
        cursor: pointer;
    }
    .suggestion:hover {
        background: #f2f2f2;
    }
</style>

<!-- Apex Jet Hotel Services Section -->
<div class="container my-5">
    <div class="hotel-section">
        <h2 class="text-center mb-4">Welcome to Apex Jet Hotel Services</h2>
        <div class="row">
            <!-- Luxury Suite Card -->
            <div class="col-12 col-md-6 col-lg-4 mb-4">
                <div class="card hotel-card">
                    <img src="https://imageio.forbes.com/specials-images/imageserve/5cdb058a5218470008b0b00f/Nobu-Ryokan-Malibu/0x0.jpg?format=jpg&height=1009&width=2000" class="card-img-top" alt="Luxury Suite">
                    <div class="card-body text-center">
                        <h5 class="card-title">Luxury Suite</h5>
                        <p class="card-text text-dark">Experience world-class comfort with elegant interiors and premium amenities.</p>
                    </div>
                </div>
            </div>

            <!-- Executive Room Card -->
            <div class="col-12 col-md-6 col-lg-4 mb-4">
                <div class="card hotel-card">
                    <img src="https://www.ca.kayak.com/news/wp-content/uploads/sites/186/2023/08/THEME_HOTEL_SIGN_FIVE_STARS_FACADE_BUILDING_GettyImages-1320779330-3.jpg" class="card-img-top" alt="Executive Room">
                    <div class="card-body text-center">
                        <h5 class="card-title">Executive Room</h5>
                        <p class="card-text text-dark">Designed for business travelers, offering a spacious workspace and cozy ambiance.</p>
                    </div>
                </div>
            </div>

            <!-- Deluxe Room Card -->
            <div class="col-12 col-md-6 col-lg-4 mb-4">
                <div class="card hotel-card">
                    <img src="https://dynamic-media-cdn.tripadvisor.com/media/photo-o/21/88/be/20/caption.jpg?w=300&h=300&s=1" class="card-img-top" alt="Deluxe Room">
                    <div class="card-body text-center">
                        <h5 class="card-title">Deluxe Room</h5>
                        <p class="card-text text-dark">A blend of luxury and affordability with modern furnishings and top-tier service.</p>
                    </div>
                </div>
            </div>

            <!-- Presidential Suite Card -->
            <div class="col-12 col-md-6 col-lg-4 mb-4">
                <div class="card hotel-card">
                    <img src="https://dynamic-media-cdn.tripadvisor.com/media/photo-o/2c/b0/b9/d0/cheap-hotels.jpg?w=1200&h=-1&s=1" class="card-img-top" alt="Presidential Suite">
                    <div class="card-body text-center">
                        <h5 class="card-title">Presidential Suite</h5>
                        <p class="card-text text-dark">An exclusive stay with VIP services, private lounge, and breathtaking views.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
