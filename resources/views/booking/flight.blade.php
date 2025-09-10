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
<!--<iframe -->
<!--    width="853" -->
<!--    height="480" -->
<!--    src="https://www.youtube.com/embed/0uAQ7OggwF0?autoplay=1&mute=1" -->
<!--    title="Top 8 Most Expensive Billionaire Private Jets" -->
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
                        Apexjet Flight Booking
                    </h2>
                    <p class="text-muted" style="font-size:clamp(1rem, 3vw, 1.2rem); max-width: 600px; margin:auto;">
                        Book your next flight with Apex Jets. Fill in the details below to find the best flight options tailored to your travel needs.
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

   <div class="container-fluid d-flex justify-content-center align-items-center min-vh-90">
   <form action="{{ route('booking.store') }}" method="POST" 
      class="p-4 shadow-lg rounded w-100 w-md-75 w-lg-50"
      style="background: rgba(161, 149, 120, 0.85); position: relative; max-width: 600px;">
    @csrf

    <!-- Departure Input -->
    <div class="mb-3 position-relative">
        <label for="departure" class="form-label">Departure</label>
        <div class="input-group">
            <span class="input-group-text bg-white border-0 shadow-sm">
                <i class="fas fa-plane-departure text-primary"></i>
            </span>
            <input type="text" class="form-control border-0 shadow-sm"
                   id="departure" name="origin" required placeholder="Enter departure city or IATA code"
                   autocomplete="off">
        </div>
        <div id="departure-suggestions" class="autocomplete-dropdown"></div>
    </div>

    <!-- Destination Input -->
    <div class="mb-3 position-relative">
        <label for="destination" class="form-label">Destination</label>
        <div class="input-group">
            <span class="input-group-text bg-white border-0 shadow-sm">
                <i class="fas fa-plane-arrival text-primary"></i>
            </span>
            <input type="text" class="form-control border-0 shadow-sm"
                   id="destination" name="destination" required placeholder="Enter destination city or IATA code"
                   autocomplete="off">
        </div>
        <div id="destination-suggestions" class="autocomplete-dropdown"></div>
    </div>

    <!-- Departure Date -->
    <div class="mb-3">
        <label for="departure-date" class="form-label">Departure Date</label>
        <input type="date" class="form-control border-0 shadow-sm" id="departure-date" name="departure_date" required>
    </div>

    <!-- Return Date -->
    <div class="mb-3">
        <label for="return-date" class="form-label">Return Date</label>
        <input type="date" class="form-control border-0 shadow-sm" id="return-date" name="return_date">
    </div>

    <!-- Departure Time -->
    <div class="mb-3">
        <label for="departure-time" class="form-label">Departure Time</label>
        <input type="time" class="form-control border-0 shadow-sm" id="departure-time" name="departure_time" required>
    </div>

    <!-- Number of Passengers -->
    <div class="mb-3">
        <label for="passengers" class="form-label">Number of Passengers</label>
        <input type="number" class="form-control border-0 shadow-sm" id="passengers" name="passengers" min="1" max="3" required>
    </div>

    <!-- Flight Class -->
    <div class="mb-3">
        <label for="class-type" class="form-label">Class</label>
        <select class="form-select border-0 shadow-sm" id="class-type" name="cabin_class" required>
            <option value="ECONOMY">Economy</option>
            <option value="BUSINESS">Business</option>
            <option value="FIRST">First Class</option>
            <option value="PREMIUM_ECONOMY">Premium Economy</option>
        </select>
    </div>

    <!-- Submit Button -->
    <div class="text-center mt-3">
        <button type="submit" class="btn w-100 shadow"
                style="background: #F26A00; color:white; font-weight:bold; border-radius:30px; padding:10px 20px;">
            <i class="fas fa-plane"></i> Book Flight
        </button>
    </div>
</form>
</div>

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
    { code: "SYD", name: "Sydney Kingsford Smith Airport (Australia)" },
    { code: "ATL", name: "Hartsfield-Jackson Atlanta International Airport (USA)" },
    { code: "SFO", name: "San Francisco International Airport (USA)" },
    { code: "MIA", name: "Miami International Airport (USA)" },
    { code: "IAH", name: "George Bush Intercontinental Airport (Houston, USA)" },
    { code: "SEA", name: "Seattle-Tacoma International Airport (USA)" },
    { code: "YYZ", name: "Toronto Pearson International Airport (Canada)" },
    { code: "YVR", name: "Vancouver International Airport (Canada)" },
    { code: "MEX", name: "Mexico City International Airport (Mexico)" },
    { code: "GRU", name: "São Paulo-Guarulhos International Airport (Brazil)" },
    { code: "EZE", name: "Ministro Pistarini International Airport (Buenos Aires, Argentina)" },
    { code: "SCL", name: "Comodoro Arturo Merino Benítez International Airport (Chile)" },
    { code: "FRA", name: "Frankfurt am Main Airport (Germany)" },
    { code: "MUC", name: "Munich Airport (Germany)" },
    { code: "AMS", name: "Amsterdam Schiphol Airport (Netherlands)" },
    { code: "FCO", name: "Leonardo da Vinci–Fiumicino Airport (Rome, Italy)" },
    { code: "MAD", name: "Adolfo Suárez Madrid–Barajas Airport (Spain)" },
    { code: "BCN", name: "Barcelona–El Prat Airport (Spain)" },
    { code: "ZRH", name: "Zurich Airport (Switzerland)" },
    { code: "VIE", name: "Vienna International Airport (Austria)" },
    { code: "IST", name: "Istanbul Airport (Turkey)" },
    { code: "ICN", name: "Incheon International Airport (Seoul, South Korea)" },
    { code: "HKG", name: "Hong Kong International Airport (Hong Kong)" },
    { code: "BKK", name: "Suvarnabhumi Airport (Bangkok, Thailand)" },
    { code: "SIN", name: "Singapore Changi Airport (Singapore)" },
    { code: "KUL", name: "Kuala Lumpur International Airport (Malaysia)" },
    { code: "MNL", name: "Ninoy Aquino International Airport (Manila, Philippines)" },
    { code: "CGK", name: "Soekarno-Hatta International Airport (Jakarta, Indonesia)" },
    { code: "DEL", name: "Indira Gandhi International Airport (Delhi, India)" },
    { code: "BOM", name: "Chhatrapati Shivaji Maharaj International Airport (Mumbai, India)" },
    { code: "JNB", name: "O.R. Tambo International Airport (Johannesburg, South Africa)" },
    { code: "CPT", name: "Cape Town International Airport (South Africa)" },
    { code: "DOH", name: "Hamad International Airport (Doha, Qatar)" },
    { code: "AUH", name: "Abu Dhabi International Airport (UAE)" },
    { code: "DME", name: "Domodedovo International Airport (Moscow, Russia)" },
    { code: "SVO", name: "Sheremetyevo International Airport (Moscow, Russia)" },
    { code: "LED", name: "Pulkovo Airport (Saint Petersburg, Russia)" },
    { code: "GIG", name: "Rio de Janeiro–Galeão International Airport (Brazil)" },
    { code: "LIM", name: "Jorge Chávez International Airport (Lima, Peru)" },
    { code: "BOG", name: "El Dorado International Airport (Bogotá, Colombia)" },
    { code: "CCS", name: "Simón Bolívar International Airport (Caracas, Venezuela)" },
    { code: "LIS", name: "Humberto Delgado Airport (Lisbon, Portugal)" },
    { code: "OSL", name: "Oslo Gardermoen Airport (Norway)" },
    { code: "ARN", name: "Stockholm Arlanda Airport (Sweden)" },
    { code: "CPH", name: "Copenhagen Airport (Denmark)" },
    { code: "HEL", name: "Helsinki-Vantaa Airport (Finland)" },
    { code: "DUB", name: "Dublin Airport (Ireland)" },
    { code: "WAW", name: "Warsaw Chopin Airport (Poland)" },
    { code: "BUD", name: "Budapest Ferenc Liszt International Airport (Hungary)" },
    { code: "PRG", name: "Václav Havel Airport Prague (Czech Republic)" },
    { code: "ATH", name: "Athens International Airport (Greece)" },
    { code: "BEG", name: "Belgrade Nikola Tesla Airport (Serbia)" },
    { code: "SOF", name: "Sofia Airport (Bulgaria)" },
    { code: "OTP", name: "Henri Coandă International Airport (Romania)" },
    { code: "EVN", name: "Zvartnots International Airport (Armenia)" },
    { code: "TBS", name: "Tbilisi International Airport (Georgia)" },
    { code: "ALA", name: "Almaty International Airport (Kazakhstan)" },
    { code: "TAS", name: "Tashkent International Airport (Uzbekistan)" },
    { code: "ATL", name: "Hartsfield-Jackson Atlanta International Airport (USA)" },
    { code: "PEK", name: "Beijing Capital International Airport (China)" },
    { code: "LHR", name: "London Heathrow Airport (UK)" },
    { code: "ORD", name: "O'Hare International Airport (USA)" },
    { code: "LAX", name: "Los Angeles International Airport (USA)" },
    { code: "DFW", name: "Dallas/Fort Worth International Airport (USA)" },
    { code: "JFK", name: "John F. Kennedy International Airport (USA)" },
    { code: "SIN", name: "Singapore Changi Airport (Singapore)" },
    { code: "HKG", name: "Hong Kong International Airport (Hong Kong)" },
    { code: "AMS", name: "Amsterdam Schiphol Airport (Netherlands)" },
    { code: "FRA", name: "Frankfurt am Main Airport (Germany)" },
    { code: "IST", name: "Istanbul Airport (Turkey)" },
    { code: "PVG", name: "Shanghai Pudong International Airport (China)" },
    { code: "ICN", name: "Incheon International Airport (South Korea)" },
    { code: "SYD", name: "Sydney Kingsford Smith Airport (Australia)" },
    { code: "MIA", name: "Miami International Airport (USA)" },
    { code: "MUC", name: "Munich Airport (Germany)" },
    { code: "GRU", name: "São Paulo-Guarulhos International Airport (Brazil)" },
    { code: "YYZ", name: "Toronto Pearson International Airport (Canada)" },
    { code: "SFO", name: "San Francisco International Airport (USA)" },
    { code: "BCN", name: "Barcelona–El Prat Airport (Spain)" },
    { code: "BOM", name: "Chhatrapati Shivaji Maharaj International Airport (India)" },
    { code: "EZE", name: "Ministro Pistarini International Airport (Argentina)" },
    { code: "JNB", name: "O.R. Tambo International Airport (South Africa)" },
    { code: "DXB", name: "Dubai International Airport (UAE)" },
    { code: "DEL", name: "Indira Gandhi International Airport (India)" },
    { code: "KUL", name: "Kuala Lumpur International Airport (Malaysia)" },
    { code: "SVO", name: "Sheremetyevo International Airport (Russia)" },
    { code: "GIG", name: "Rio de Janeiro/Galeão International Airport (Brazil)" },
    { code: "ZRH", name: "Zurich Airport (Switzerland)" },
    { code: "CPH", name: "Copenhagen Airport (Denmark)" },
    { code: "VIE", name: "Vienna International Airport (Austria)" },
    { code: "OSL", name: "Oslo Gardermoen Airport (Norway)" },
    { code: "ARN", name: "Stockholm Arlanda Airport (Sweden)" },
    { code: "DME", name: "Domodedovo International Airport (Russia)" },
    { code: "HND", name: "Haneda Airport (Japan)" },
    { code: "NRT", name: "Narita International Airport (Japan)" },
    { code: "HEL", name: "Helsinki-Vantaa Airport (Finland)" },
    { code: "BKK", name: "Suvarnabhumi Airport (Thailand)" },
    { code: "MAN", name: "Manchester Airport (UK)" },
    { code: "BRU", name: "Brussels Airport (Belgium)" },
    { code: "LIS", name: "Lisbon Humberto Delgado Airport (Portugal)" },
    { code: "DUB", name: "Dublin Airport (Ireland)" },
    { code: "PRG", name: "Václav Havel Airport Prague (Czech Republic)" },
    { code: "WAW", name: "Warsaw Chopin Airport (Poland)" },
    { code: "LED", name: "Pulkovo Airport (Russia)" },
    { code: "GVA", name: "Geneva Airport (Switzerland)" },
    { code: "CGK", name: "Soekarno–Hatta International Airport (Indonesia)" },
    { code: "ICN", name: "Incheon International Airport (South Korea)" },
    { code: "TPE", name: "Taiwan Taoyuan International Airport (Taiwan)" },
    { code: "HKG", name: "Hong Kong International Airport (Hong Kong)" },
    { code: "MEX", name: "Mexico City International Airport (Mexico)" },
    { code: "SCL", name: "Comodoro Arturo Merino Benítez International Airport (Chile)" },
    { code: "LIM", name: "Jorge Chávez International Airport (Peru)" },
    { code: "BOG", name: "El Dorado International Airport (Colombia)" },
    { code: "PTY", name: "Tocumen International Airport (Panama)" },
    { code: "JED", name: "King Abdulaziz International Airport (Saudi Arabia)" },
    { code: "RUH", name: "King Khalid International Airport (Saudi Arabia)" },
    { code: "DOH", name: "Hamad International Airport (Qatar)" },
    { code: "MNL", name: "Ninoy Aquino International Airport (Philippines)" },
    { code: "AKL", name: "Auckland Airport (New Zealand)" },
    { code: "BNE", name: "Brisbane Airport (Australia)" },
    { code: "PER", name: "Perth Airport (Australia)" },
    { code: "MEL", name: "Melbourne Airport (Australia)" },
    { code: "CPT", name: "Cape Town International Airport (South Africa)" },
    { code: "LOS", name: "Murtala Muhammed International Airport (Nigeria)" },
    { code: "ACC", name: "Kotoka International Airport (Ghana)" },
    { code: "ADD", name: "Addis Ababa Bole International Airport (Ethiopia)" },
    { code: "NBO", name: "Jomo Kenyatta International Airport (Kenya)" },
    { code: "DAR", name: "Julius Nyerere International Airport (Tanzania)" },
    { code: "CUN", name: "Cancún International Airport (Mexico)" },
    { code: "SJU", name: "Luis Muñoz Marín International Airport (Puerto Rico)" },
    { code: "GDL", name: "Guadalajara International Airport (Mexico)" },
    { code: "YVR", name: "Vancouver International Airport (Canada)" },
    { code: "YUL", name: "Montréal–Trudeau International Airport (Canada)" },
    { code: "YYC", name: "Calgary International Airport (Canada)" },
    { code: "PDX", name: "Portland International Airport (USA)" },
    { code: "PHX", name: "Phoenix Sky Harbor International Airport (USA)" },
    { code: "CLT", name: "Charlotte Douglas International Airport (USA)" },
    { code: "BOS", name: "Boston Logan International Airport (USA)" },
    { code: "SEA", name: "Seattle-Tacoma International Airport (USA)" },
    { code: "DEN", name: "Denver International Airport (USA)" },
     { code: "GMP", name: "Gimpo International Airport (South Korea)" },
    { code: "HAN", name: "Noi Bai International Airport (Vietnam)" },
    { code: "SGN", name: "Tan Son Nhat International Airport (Vietnam)" },
    { code: "KIX", name: "Kansai International Airport (Japan)" },
    { code: "CTS", name: "New Chitose Airport (Japan)" },
    { code: "OKA", name: "Naha Airport (Japan)" },
    { code: "CEB", name: "Mactan-Cebu International Airport (Philippines)" },
    { code: "DAD", name: "Da Nang International Airport (Vietnam)" },
    { code: "SUB", name: "Juanda International Airport (Indonesia)" },
    { code: "DPS", name: "Ngurah Rai International Airport (Indonesia)" },
    { code: "CGO", name: "Zhengzhou Xinzheng International Airport (China)" },
    { code: "TAO", name: "Qingdao Jiaodong International Airport (China)" },
    { code: "XIY", name: "Xi'an Xianyang International Airport (China)" },
    { code: "KMG", name: "Kunming Changshui International Airport (China)" },
    { code: "TSN", name: "Tianjin Binhai International Airport (China)" },
    { code: "TYN", name: "Taiyuan Wusu International Airport (China)" },
    { code: "HAK", name: "Haikou Meilan International Airport (China)" },
    { code: "FOC", name: "Fuzhou Changle International Airport (China)" },
    { code: "NGB", name: "Ningbo Lishe International Airport (China)" },
    { code: "HRB", name: "Harbin Taiping International Airport (China)" },
    { code: "XMN", name: "Xiamen Gaoqi International Airport (China)" },
    { code: "WNZ", name: "Wenzhou Longwan International Airport (China)" },
    { code: "NNG", name: "Nanning Wuxu International Airport (China)" },
    { code: "CTU", name: "Chengdu Shuangliu International Airport (China)" },
    { code: "HFE", name: "Hefei Xinqiao International Airport (China)" },
    { code: "MFM", name: "Macau International Airport (Macau)" },
    { code: "KWE", name: "Guiyang Longdongbao International Airport (China)" },
    { code: "KHN", name: "Nanchang Changbei International Airport (China)" },
    { code: "CJU", name: "Jeju International Airport (South Korea)" },
    { code: "PUS", name: "Gimhae International Airport (South Korea)" },
    { code: "DAC", name: "Hazrat Shahjalal International Airport (Bangladesh)" },
    { code: "CCU", name: "Netaji Subhas Chandra Bose International Airport (India)" },
    { code: "HYD", name: "Rajiv Gandhi International Airport (India)" },
    { code: "MAA", name: "Chennai International Airport (India)" },
    { code: "BLR", name: "Kempegowda International Airport (India)" },
    { code: "COK", name: "Cochin International Airport (India)" },
    { code: "GOI", name: "Goa International Airport (India)" },
    { code: "AMD", name: "Sardar Vallabhbhai Patel International Airport (India)" },
    { code: "PNQ", name: "Pune International Airport (India)" },
    { code: "BBI", name: "Biju Patnaik International Airport (India)" },
    { code: "LKO", name: "Chaudhary Charan Singh International Airport (India)" },
    { code: "TRV", name: "Trivandrum International Airport (India)" },
    { code: "VGA", name: "Vijayawada International Airport (India)" },
    { code: "IXB", name: "Bagdogra International Airport (India)" },
    { code: "IXC", name: "Chandigarh International Airport (India)" },
    { code: "PAT", name: "Jay Prakash Narayan International Airport (India)" },
    { code: "VTZ", name: "Visakhapatnam International Airport (India)" },
    { code: "KHI", name: "Jinnah International Airport (Pakistan)" },
    { code: "ISB", name: "Islamabad International Airport (Pakistan)" },
    { code: "LHE", name: "Allama Iqbal International Airport (Pakistan)" },
    { code: "MLE", name: "Velana International Airport (Maldives)" },
    { code: "RGN", name: "Yangon International Airport (Myanmar)" },
    { code: "SGN", name: "Tan Son Nhat International Airport (Vietnam)" },
    { code: "HAN", name: "Noi Bai International Airport (Vietnam)" },
    { code: "VTE", name: "Wattay International Airport (Laos)" },
    { code: "PNH", name: "Phnom Penh International Airport (Cambodia)" },
    { code: "REP", name: "Siem Reap International Airport (Cambodia)" },
    { code: "SAH", name: "Sanaa International Airport (Yemen)" },
    { code: "DMM", name: "King Fahd International Airport (Saudi Arabia)" },
    { code: "MED", name: "Prince Mohammad bin Abdulaziz International Airport (Saudi Arabia)" },
    { code: "GIZ", name: "Jizan Regional Airport (Saudi Arabia)" },
    { code: "AHB", name: "Abha International Airport (Saudi Arabia)" },
    { code: "TAI", name: "Taiz International Airport (Yemen)" },
    { code: "BOM", name: "Chhatrapati Shivaji Maharaj International Airport (India)" },
    { code: "MCT", name: "Muscat International Airport (Oman)" },
    { code: "HBE", name: "Borg El Arab Airport (Egypt)" },
    { code: "CAI", name: "Cairo International Airport (Egypt)" },
    { code: "SSH", name: "Sharm El Sheikh International Airport (Egypt)" },
    { code: "LXR", name: "Luxor International Airport (Egypt)" },
    { code: "TUN", name: "Tunis–Carthage International Airport (Tunisia)" },
    { code: "CMN", name: "Mohammed V International Airport (Morocco)" },
    { code: "RAK", name: "Marrakesh Menara Airport (Morocco)" },
    { code: "DSS", name: "Blaise Diagne International Airport (Senegal)" },
    { code: "ABV", name: "Nnamdi Azikiwe International Airport (Nigeria)" },
    { code: "KAN", name: "Mallam Aminu Kano International Airport (Nigeria)" },
    { code: "PHC", name: "Port Harcourt International Airport (Nigeria)" },
    { code: "CPT", name: "Cape Town International Airport (South Africa)" },
    { code: "HRE", name: "Robert Gabriel Mugabe International Airport (Zimbabwe)" },
    { code: "FIH", name: "N'djili Airport (Democratic Republic of the Congo)" },
    { code: "WDH", name: "Hosea Kutako International Airport (Namibia)" },
    { code: "GBE", name: "Sir Seretse Khama International Airport (Botswana)" },
    { code: "LUN", name: "Kenneth Kaunda International Airport (Zambia)" },
    { code: "MPM", name: "Maputo International Airport (Mozambique)" }
    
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
<script>
document.addEventListener("DOMContentLoaded", function () {
    const departureInput = document.getElementById("departure");
    const destinationInput = document.getElementById("destination");

    function validateIATA(input) {
        input.addEventListener("input", function () {
            // Remove any numbers and enforce uppercase letters only
            this.value = this.value.replace(/[^A-Za-z]/g, "").toUpperCase();

            // Ensure exactly 3 letters
            if (this.value.length > 3) {
                this.value = this.value.substring(0, 3);
            }
        });
    }

    validateIATA(departureInput);
    validateIATA(destinationInput);
});
</script>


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

            </div>
        </div>
    </div>
</div>
<<!-<!-- Flight Booking Section -->
<div class="container my-5">
    <div class="flight-section">
        <h2 class="text-center mb-4">Explore Our Flight Options</h2>
        <div class="row">
            <!-- Economy Class Card -->
            <div class="col-12 col-md-6 col-lg-4 mb-4">
                <div class="card flight-card">
                    <img src="https://www.guentherkg.de/media/4e/4a/3c/1722528524/1658apex.jpg?ts=1722528524" class="card-img-top" alt="Economy Class">
                    <div class="card-body text-center">
                        <h5 class="card-title">Economy Class</h5>
                        <p class="card-text text-dark">Affordable and comfortable seating for budget-friendly travelers.</p>
                    </div>
                </div>
            </div>

            <!-- Business Class Card -->
            <div class="col-12 col-md-6 col-lg-4 mb-4">
                <div class="card flight-card">
                    <img src="https://horizon-air-ambulance.com/images/Lear%2036XR.jpg" class="card-img-top" alt="Business Class">
                    <div class="card-body text-center">
                        <h5 class="card-title">Business Class</h5>
                        <p class="card-text text-dark">Spacious seating, gourmet meals, and priority services for business travelers.</p>
                    </div>
                </div>
            </div>

            <!-- First Class Card -->
            <div class="col-12 col-md-6 col-lg-4 mb-4">
                <div class="card flight-card">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSZSjB1FsXZzvUgQkCC7B3EFG_J4No9ojHeag&s" class="card-img-top" alt="First Class">
                    <div class="card-body text-center">
                        <h5 class="card-title">First Class</h5>
                        <p class="card-text text-dark">Ultimate luxury with private suites, fine dining, and premium services.</p>
                    </div>
                </div>
            </div>

            <!-- Private Jet Card -->
            <div class="col-12 col-md-6 col-lg-4 mb-4">
                <div class="card flight-card">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSoiVh9P_nHOB4vo0mI-PXJCMI_XndwAugfmQ&s" class="card-img-top" alt="Private Jet">
                    <div class="card-body text-center">
                        <h5 class="card-title">Private Jet</h5>
                        <p class="card-text text-dark">Exclusive private jet charters for a tailored and luxurious experience.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
