@extends("layouts.app")

@section("content")

<head>
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: "{{ session('success') }}",
                confirmButtonColor: '#003366'
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Oops!',
                text: "{{ session('error') }}",
                confirmButtonColor: '#d33'
            });
        @endif
    });
</script>

        <!-- page-banner start -->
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
                            <li class="breadcrumb-item active" aria-current="page">Airplanes</li>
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
    <!-- page-banner end -->

    <!-- similar-work start -->
<section class="similar-work services-work bg-dark_white pb-xs-80 pt-xs-80 pt-sm-100 pb-sm-100 pt-md-100 pb-md-100 pt-120 pb-120 overflow-hidden">
    <div class="container" id="serviceSearch">
        <div class="pb-3">
            <h4>Total result of <span style="text-transform:capitalize">planes and hotels</span>:100</h4>
        </div>
        <div class="row mb-minus-30">
            <div class="col-lg-4 col-md-6">
                <div class="similar-work__item mb-30 d-flex justify-content-between flex-column">
                    <div class="top d-flex align-items-center">
                        <h4 class="title color-d_black"><a href="">Airline Booking</a></h4>
                    </div>

                    <div class="bottom">
                        <a href="#">
                            <div class="media overflow-hidden">
                                <img src="https://apexjet.aero/wp-content/uploads/2019/11/N411BL-King-Air-200.jpg" class="img-fluid" alt="Airline Booking">
                            </div>
                        </a>

                        <div class="text pt-30 pr-30 pb-30 pl-30 pt-sm-20 pt-xs-15 pr-sm-20 pr-xs-15 pb-sm-20 pb-xs-15 pl-sm-20 pl-xs-15 font-la">
                            <p>With our Airline Booking service, we offer seamless flight booking options across various airlines. Plan your next trip with ease, and choose the perfect flight to match your schedule and budget.</p>
                        </div>

                        <a href="/booking/flight" class="theme-btn text-center fw-600">
                            Book Now <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="similar-work__item mb-30 d-flex justify-content-between flex-column">
                    <div class="top d-flex align-items-center">
                        <h4 class="title color-d_black"><a href="">Luxury Hotel Stays</a></h4>
                    </div>

                    <div class="bottom">
                        <a href="/fetch">
                            <div class="media overflow-hidden">
                                <img src="https://dynamic-media-cdn.tripadvisor.com/media/photo-o/23/50/a5/cd/hotel-apex.jpg?w=700&h=-1&s=1" class="img-fluid" alt="Luxury Hotels">
                            </div>
                        </a>

                        <div class="text pt-30 pr-30 pb-30 pl-30 pt-sm-20 pt-xs-15 pr-sm-20 pr-xs-15 pb-sm-20 pb-xs-15 pl-sm-20 pl-xs-15 font-la">
                            <p>Our Luxury Hotel Stays offer top-notch accommodations for travelers seeking an upscale experience. Choose from a variety of locations and enjoy world-class amenities during your stay.</p>
                        </div>

                        <a href="/booking/hotel" class="theme-btn text-center fw-600">
                            Book Now <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="similar-work__item mb-30 d-flex justify-content-between flex-column">
                    <div class="top d-flex align-items-center">
                        <h4 class="title color-d_black"><a href="">Flight Chartering</a></h4>
                    </div>

                    <div class="bottom">
                        <a href="#">
                            <div class="media overflow-hidden">
                                <img src="https://apexjet.aero/wp-content/uploads/2019/11/N411BL-King-Air-200.jpg" class="img-fluid" alt="Beach Resorts">
                            </div>
                        </a>

                        <div class="text pt-30 pr-30 pb-30 pl-30 pt-sm-20 pt-xs-15 pr-sm-20 pr-xs-15 pb-sm-20 pb-xs-15 pl-sm-20 pl-xs-15 font-la">
                            <p>Experience luxury and convenience with our Flight Chartering Services. Enjoy private, seamless, and personalized air travel tailored to your needs, whether for business, leisure, or special occasions.</p>
                        </div>

                        <a href="/booking" class="theme-btn text-center fw-600">
                            Book Now <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="pt-3">
            <!-- Additional content or spacing can be added here -->
        </div>
    </div>
</section>
<!-- similar-work end -->


    <style>
        @keyframes wobble {
            0% {
                transform: none;
            }

            25% {
                transform: translateX(-25%);
            }

            50% {
                transform: translateX(25%);
            }

            75% {
                transform: translateX(-25%);
            }

            100% {
                transform: none;
            }
        }

        .shakeicon {
            -webkit-animation-name: wobble;
            -moz-animation-name: wobble;
            -o-animation-name: wobble;
            animation-name: wobble;
            -webkit-animation-duration: 3s;
            -moz-animation-duration: 3s;
            -o-animation-duration: 3s;
            animation-duration: 3s;
            -webkit-animation-fill-mode: both;
            -moz-animation-fill-mode: both;
            -o-animation-fill-mode: both;
            animation-fill-mode: both;
            -webkit-animation-iteration-count: infinite;
            -moz-animation-iteration-count: infinite;
            -o-animation-iteration-count: infinite;
            animation-iteration-count: infinite;
            -webkit-animation-delay: 1s;
            -moz-animation-delay: 1s;
            -o-animation-delay: 1s;
            animation-delay: 1s;
        }

        .page-item.active .page-link {
            z-index: 3;
            color: #fff;
            background-color: #F26B04;
            border-color: #F26B04;
        }

        .page-link {
            position: relative;
            display: block;
            color: #F26B04;
            text-decoration: none;
            background-color: #fff;
            border: 1px solid #dee2e6;
            transition: color .15s ease-in-out,background-color .15s ease-in-out,border-color .15s ease-in-out,box-shadow .15s ease-in-out;
        }

        @media screen and (max-width: 600px) {
            .mob-display {
                display: block;
            }
        }

        .contact-fixed {
            position: fixed;
            bottom: 0%;
            right: 0px;
            width: 100%;
            z-index: 99;
        }
    </style>

@endsection
