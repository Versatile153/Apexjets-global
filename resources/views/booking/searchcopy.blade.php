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
   <iframe width="853" height="480" 
      src="https://www.youtube.com/embed/mIasrk7c1uE?autoplay=1&mute=1" 
      title="Phenom 300 is World's Best-Selling Light Jet for 12 Years | Embraer Executive Jets" 
      frameborder="0" 
      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
      referrerpolicy="strict-origin-when-cross-origin" 
      allowfullscreen>
   </iframe>
</div>

<div class="overlay"></div>

<!-- Booking Form -->
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg p-4 form-container">
                <div class="container text-center my-4">
    <h2 class="mb-3" style="font-size:clamp(1.5rem, 5vw, 2.5rem); font-weight:bold;">Book a Flight</h2>
    <p class="text-muted" style="font-size:clamp(1rem, 3vw, 1.2rem); max-width: 600px; margin:auto;">
        Plan your next trip with ease. Fill in the details below to get a personalized flight quote.
    </p>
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

<form action="/booking/search/results" method="POST" class="p-4 shadow-lg rounded bg-white">
    @csrf

    <div class="row g-3">
        <!-- Departure Airport -->
        <div class="col-12 col-md-6 position-relative">
            <label for="departure" class="form-label">Departure Airport</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-0 shadow-sm"><i class="fas fa-plane-departure text-primary"></i></span>
                <input type="text" class="form-control border-0 shadow-sm @error('origin') is-invalid @enderror" 
                       id="departure" name="origin" required 
                       minlength="3" maxlength="3" pattern="[A-Z]{3}" title="Enter a valid 3-letter IATA code (e.g., LAX, JFK)" 
                       autocomplete="off" value="{{ old('origin') }}">
            </div>
            <div id="departure-suggestions" class="autocomplete-dropdown"></div>
            @error('origin')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Destination Airport -->
        <div class="col-12 col-md-6 position-relative">
            <label for="destination" class="form-label">Destination Airport</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-0 shadow-sm"><i class="fas fa-plane-arrival text-primary"></i></span>
                <input type="text" class="form-control border-0 shadow-sm @error('destination') is-invalid @enderror" 
                       id="destination" name="destination" required 
                       minlength="3" maxlength="3" pattern="[A-Z]{3}" title="Enter a valid 3-letter IATA code (e.g., LAX, JFK)"
                       autocomplete="off" value="{{ old('destination') }}">
            </div>
            <div id="destination-suggestions" class="autocomplete-dropdown"></div>
            @error('destination')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="row g-3">
        <!-- Departure Date & Time -->
        <div class="col-12 col-md-6">
            <label for="departure_date" class="form-label">Departure Date & Time</label>
            <input type="datetime-local" class="form-control border-0 shadow-sm @error('departure_date') is-invalid @enderror"
                   id="departure_date" name="departure_date" required 
                   min="{{ now()->addDay()->format('Y-m-d\TH:i') }}" value="{{ old('departure_date') }}">
            @error('departure_date')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Return Date & Time (Optional) -->
        <div class="col-12 col-md-6">
            <label for="return_date" class="form-label">Return Date & Time (Optional)</label>
            <input type="datetime-local" class="form-control border-0 shadow-sm @error('return_date') is-invalid @enderror" 
                   id="return_date" name="return_date" value="{{ old('return_date') }}">
            @error('return_date')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="row g-3">
        <!-- Number of Passengers -->
        <div class="col-12 col-md-6">
            <label for="passengers" class="form-label">Number of Passengers</label>
            <input type="number" class="form-control border-0 shadow-sm @error('passengers') is-invalid @enderror" 
                   id="passengers" name="passengers" min="1" required value="{{ old('passengers', 1) }}">
            @error('passengers')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Preferred Aircraft -->
        <div class="col-12 col-md-6">
            <label for="aircraft_type" class="form-label">Preferred Aircraft</label>
            <select class="form-select border-0 shadow-sm @error('aircraft_type') is-invalid @enderror" 
                    id="aircraft_type" name="aircraft_type">
                <option value="">Select Aircraft</option>
                <option value="Light Jet" {{ old('aircraft_type') == 'Light Jet' ? 'selected' : '' }}>Light Jet</option>
                <option value="Midsize Jet" {{ old('aircraft_type') == 'Midsize Jet' ? 'selected' : '' }}>Midsize Jet</option>
                <option value="Heavy Jet" {{ old('aircraft_type') == 'Heavy Jet' ? 'selected' : '' }}>Heavy Jet</option>
                <option value="Turboprop" {{ old('aircraft_type') == 'Turboprop' ? 'selected' : '' }}>Turboprop</option>
            </select>
            @error('aircraft_type')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <!-- Special Requests -->
    <div class="mb-3">
        <label for="special_requests" class="form-label">Special Requests</label>
        <textarea class="form-control border-0 shadow-sm @error('special_requests') is-invalid @enderror" 
                  id="special_requests" name="special_requests" rows="3" 
                  placeholder="E.g., Catering, Luggage, Pets, VIP Services">{{ old('special_requests') }}</textarea>
        @error('special_requests')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="text-center">
        <button type="submit" class="btn w-100 shadow" style="background:#F26A00; color:white; font-weight:bold; border-radius:30px; padding:10px 20px;">
            <i class="fas fa-paper-plane"></i> Request Quote
        </button>
    </div>
</form>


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

<!-- Aircraft Display Section -->
<div class="container my-5">
    <div class="aircraft-section">
        <h2 class="text-center mb-4">Explore Our Aircraft Options</h2>
        <div class="row">
            <div class="col-md-3">
                <div class="card aircraft-card">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRD4r-XtH9VvaIIAWjEx3Jnq13GXR4FwRJkYg&s" class="card-img-top" alt="Light Jet">
                    <div class="card-body text-center">
                        <h5 class="card-title">Light Jet</h5>
                        <p class="card-text">Perfect for short-distance travel with a capacity of 4-7 passengers.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card aircraft-card">
                    <img src="https://essexaviation.com/wp-content/uploads/2024/02/midsize-private-jets-.jpg" class="card-img-top" alt="Midsize Jet">
                    <div class="card-body text-center">
                        <h5 class="card-title">Midsize Jet</h5>
                        <p class="card-text">Ideal for regional flights, offering spacious cabins for 6-9 passengers.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card aircraft-card">
                    <img src="https://www.evojets.com/wp-content/uploads/2019/07/used-heavy-jet-for-sale-falcon-900ex.jpg" class="card-img-top" alt="Heavy Jet">
                    <div class="card-body text-center">
                        <h5 class="card-title">Heavy Jet</h5>
                        <p class="card-text">Long-haul flights with luxury features, accommodating up to 16 passengers.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
