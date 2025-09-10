@extends('layouts.app')

@section('content')


 <section class="page-banner pt-xs-60 pt-sm-80 overflow-hidden">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="page-banner__content mb-xs-10 mb-sm-15 mb-md-15 mb-20">
                        <div class="transparent-text">Airplanes</div>
                        <div class="page-title">
                            <h1 style="text-transform: capitalize">Planes and Hotels</h1>
                        </div>
                    </div>

                   <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/">Home</a></li>
        <li class="breadcrumb-item"><a href="#flights">Bookings</a></li>
        <li class="breadcrumb-item active" aria-current="page">Book a Flight Now</li>
    </ol>
</nav>

                </div>

                <div class="col-md-6">
                    <div class="page-banner__media mt-xs-30 mt-sm-40">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTN7ZqSQgB1iECHGi7rdbIUOIfqzAbcszuJ_g&s" class="img-fluid start" alt="Planes">
                        <img src="https://www.apexhotels.co.uk/media/plhjpjql/atcl-rm-tdb-bedroom2-dsc08362.jpg?anchor=center&mode=crop&width=1000&height=500&rnd=132653673916870000" class="img-fluid" alt="Hotels">
                    </div>
                </div>
            </div>
        </div>
    </section>
<div class="container mt-5" id="flights">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8 col-sm-12">
            <div class="card shadow-lg border-0 rounded p-4 animate__animated animate__fadeIn">
                <h3 class="text-center mb-4 text-primary">Book Your Flight</h3>
                <form action="{{ url('/flights') }}" method="GET" class="animate__animated animate__fadeIn animate__delay-1s">
                    <div class="mb-3">
                        <label for="departure" class="form-label">Departure City</label>
                        <input type="text" class="form-control shadow-sm" name="departure" id="departure" placeholder="Enter Departure City" required pattern="[A-Za-z\s]+" title="City name can only contain letters and spaces">
                    </div>
                    <div class="mb-3">
                        <label for="destination" class="form-label">Destination City</label>
                        <input type="text" class="form-control shadow-sm" name="destination" id="destination" placeholder="Enter Destination City" required pattern="[A-Za-z\s]+" title="City name can only contain letters and spaces">
                    </div>
                    <div class="mb-3">
                        <label for="date" class="form-label">Departure Date</label>
                        <input type="date" class="form-control shadow-sm" name="date" id="date" required>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn  w-100 btn-lg shadow hover-zoom" style="background:#F26B04;">Search Flights</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    /* Animation on hover effect */
    .hover-zoom:hover {
        transform: scale(1.1);
        transition: all 0.3s ease-in-out;
    }

    /* Shadow Effect */
    .shadow-sm {
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12), 0 1px 2px rgba(0, 0, 0, 0.24);
    }

    /* Fade-in animation for the page */
    .animate__animated {
        animation-duration: 1s;
    }

    .animate__fadeIn {
        animation-name: fadeIn;
    }

    .animate__delay-1s {
        animation-delay: 1s;
    }

    /* Card Animation */
    @keyframes fadeIn {
        0% {
            opacity: 0;
            transform: translateY(-20px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Button Hover Animation */
    .btn-primary {
        background-color: #F26B04;
        border: none;
        font-size: 16px;
        font-weight: 600;
    }

    .btn-primary:hover {
        background-color: #0056b3;
        transition: background-color 0.3s ease;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"></script>
@endpush
