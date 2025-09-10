@extends('layouts.app')

@section('content')

<style>
    body {
        margin: 0;
        overflow-x: hidden;
    }

    .video-container {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        z-index: -1;
        overflow: hidden;
    }

    .video-container iframe {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 100vw;
        height: 56.25vw; /* 16:9 aspect ratio */
        max-height: 100vh;
        max-width: 177.78vh; /* 16:9 aspect ratio */
        transform: translate(-50%, -50%);
        pointer-events: none;
    }

    .overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5); /* Dark overlay for readability */
        z-index: 0;
    }

    .form-container, .aircraft-section {
        background: rgba(255, 255, 255, 0.9);
        border-radius: 10px;
        padding: 20px;
        position: relative;
        z-index: 1;
    }

    .aircraft-section {
        background: rgba(0, 0, 0, 0.7);
        color: white;
        padding: 40px;
        border-radius: 10px;
    }
</style>

<!-- Background Video -->
<div class="video-container">
<!--<iframe width="853" height="480" -->
<!--    src="https://www.youtube.com/embed/_zeTJYlLuao?autoplay=1&mute=1" -->
<!--    title="EXCEPTIONAL LUXURY Hotel | Fairmont Doha Qatar Tour &amp; Review" -->
<!--    frameborder="0" -->
<!--    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" -->
<!--    referrerpolicy="strict-origin-when-cross-origin" -->
<!--    allowfullscreen>-->
<!--</iframe>-->



</div>

<div class="overlay"></div>

<!-- Booking Form -->
<div class="container py-5">
    <div class="row justify-content-center" style="background:#FBF7EE;">
        <div class="col-lg-8">
            <div class="card shadow-lg p-4 form-container" style="background:#213344;">
                <div class="container text-center my-4">
                    <h2 class="mb-3" style="font-size:clamp(1.5rem, 5vw, 2.5rem); font-weight:bold; color:black;">
                        Apexjet Hotel Booking
                    </h2>
                    <p class="text-muted" style="font-size:clamp(1rem, 3vw, 1.2rem); max-width: 600px; margin:auto;">
                        Plan your perfect stay with ease. Fill in the details below to find the best hotel options tailored to your needs.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<div class="container d-flex justify-content-center align-items-center vh-100">
    <form action="{{ route('hotels.list') }}" method="POST" class="p-4 shadow-lg rounded w-100" style="max-width: 500px; background: rgba(161, 149, 120, 0.85);">
        @csrf

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <h4 class="text-center mb-4 text-white">Find a Hotel</h4>

        <div class="mb-3">
            <label for="city" class="form-label text-white">City</label>
            <input type="text" class="form-control" id="city" name="city" value="{{ old('city') }}" required style="background: #f8f9fa;">
        </div>

        <div class="mb-3">
            <label for="check_in" class="form-label text-white">Check-In Date</label>
            <input type="date" class="form-control" id="check_in" name="check_in" value="{{ old('check_in') }}" required style="background: #f8f9fa;">
        </div>

        <div class="mb-3">
            <label for="check_out" class="form-label text-white">Check-Out Date</label>
            <input type="date" class="form-control" id="check_out" name="check_out" value="{{ old('check_out') }}" required style="background: #f8f9fa;">
        </div>

        <div class="mb-3">
            <label for="guests" class="form-label text-white">Guests</label>
            <input type="number" class="form-control" id="guests" name="guests" min="1" value="{{ old('guests', 1) }}" required style="background: #f8f9fa;">
        </div>

        <div class="mb-3">
            <label for="rooms" class="form-label text-white">Rooms</label>
            <input type="number" class="form-control" id="rooms" name="rooms" min="1" value="{{ old('rooms', 1) }}" required style="background: #f8f9fa;">
        </div>

        <button type="submit" class="btn w-100 shadow" style="background: #F26A00; color: white;">Find Hotels</button>
    </form>
</div>


<style>
    .autocomplete-dropdown {
        position: absolute;
        width: 100%;
        background: white;
        border: 1px solid #ddd;
        max-height: 200px;
        overflow-y: auto;
        z-index: 1000;
        display: none;
    }

    .form-control:focus {
        box-shadow: 0px 0px 5px rgba(0, 0, 255, 0.3);
    }
</style>


<!-- Styles for Dropdown -->
<style>
    .autocomplete-dropdown {
        position: absolute;
        width: 100%;
        background: white;
        border: 1px solid #ddd;
        max-height: 200px;
        overflow-y: auto;
        z-index: 1000;
        display: none;
    }
    .autocomplete-dropdown div {
        padding: 10px;
        cursor: pointer;
    }
    .autocomplete-dropdown div:hover {
        background: #FF9C00;
        color: white;
    }
</style>

<!-- JavaScript for Auto-suggestions -->
<script>
    const airports = [
        { code: "JFK", name: "John F. Kennedy International Airport (New York, USA)" },
        { code: "LAX", name: "Los Angeles International Airport (USA)" },
        { code: "ORD", name: "O'Hare International Airport (Chicago, USA)" },
        { code: "LHR", name: "London Heathrow Airport (UK)" },
        { code: "CDG", name: "Charles de Gaulle Airport (Paris, France)" },
        { code: "DXB", name: "Dubai International Airport (UAE)" },
        { code: "NRT", name: "Narita International Airport (Tokyo, Japan)" },
        { code: "HND", name: "Haneda Airport (Tokyo, Japan)" },
        { code: "PEK", name: "Beijing Capital International Airport (China)" },
        { code: "SYD", name: "Sydney Kingsford Smith Airport (Australia)" }
    ];

    function autocomplete(input, dropdownId) {
        input.addEventListener("input", function() {
            let query = this.value.toUpperCase();
            let dropdown = document.getElementById(dropdownId);
            dropdown.innerHTML = "";
            if (!query) {
                dropdown.style.display = "none";
                return;
            }

            let matches = airports.filter(airport => 
                airport.code.startsWith(query) || airport.name.toUpperCase().includes(query)
            );

            if (matches.length === 0) {
                dropdown.style.display = "none";
                return;
            }

            matches.forEach(airport => {
                let div = document.createElement("div");
                div.innerHTML = `<strong>${airport.code}</strong> - ${airport.name}`;
                div.addEventListener("click", function() {
                    input.value = airport.code;
                    dropdown.innerHTML = "";
                    dropdown.style.display = "none";
                });
                dropdown.appendChild(div);
            });

            dropdown.style.display = "block";
        });

        document.addEventListener("click", function(event) {
            if (event.target !== input) {
                document.getElementById(dropdownId).style.display = "none";
            }
        });
    }

    autocomplete(document.getElementById("departure"), "departure-suggestions");
    autocomplete(document.getElementById("destination"), "destination-suggestions");
</script>


            </div>
        </div>
    </div>
</div>
<<!-- Hotel Display Section -->
<div class="container my-5">
    <div class="hotel-section">
        <h2 class="text-center mb-4">Explore Our Hotel Options</h2>
        <div class="row">
            <!-- Budget Hotel Card -->
            <div class="col-12 col-md-6 col-lg-4 mb-4">
                <div class="card hotel-card">
                    <img src="https://i0.wp.com/vintanohotel.com/wp-content/uploads/2024/02/JMC-2678-scaled.jpg?fit=2560%2C1707&ssl=1" class="card-img-top" alt="Budget Hotel">
                    <div class="card-body text-center">
                        <h5 class="card-title">Budget Hotel</h5>
                        <p class="card-text text-dark">Affordable and comfortable, ideal for solo travelers and backpackers.</p>
                    </div>
                </div>
            </div>

            <!-- Business Hotel Card -->
            <div class="col-12 col-md-6 col-lg-4 mb-4">
                <div class="card hotel-card">
                    <img src="https://cf.bstatic.com/xdata/images/hotel/max1024x768/523384750.jpg?k=cbb1396ac1f2c7b4928be862d93a64ea04b47aba1c9425c35a2184515b520d61&o=&hp=1" class="card-img-top" alt="Business Hotel">
                    <div class="card-body text-center">
                        <h5 class="card-title">Business Hotel</h5>
                        <p class="card-text text-dark">Perfect for business travelers, featuring high-speed Wi-Fi and conference facilities.</p>
                    </div>
                </div>
            </div>

            <!-- Luxury Hotel Card -->
            <div class="col-12 col-md-6 col-lg-4 mb-4">
                <div class="card hotel-card">
                    <img src="https://ik.imagekit.io/tvlk/image/imageResource/2024/06/21/1718957715688-26316a3442d27400e8a6919f75237573.jpeg?tr=q-75" class="card-img-top" alt="Luxury Hotel">
                    <div class="card-body text-center">
                        <h5 class="card-title">Luxury Hotel</h5>
                        <p class="card-text text-dark">Experience ultimate luxury and world-class amenities for a lavish stay.</p>
                    </div>
                </div>
            </div>

            <!-- Resort Card -->
            <div class="col-12 col-md-6 col-lg-4 mb-4">
                <div class="card hotel-card">
                    <img src="https://dynamic-media-cdn.tripadvisor.com/media/photo-o/2c/b0/b9/d0/cheap-hotels.jpg?w=1200&h=-1&s=1" class="card-img-top" alt="Resort">
                    <div class="card-body text-center">
                        <h5 class="card-title">Resort</h5>
                        <p class="card-text text-dark">Enjoy a relaxing vacation with beachfront views and all-inclusive services.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
