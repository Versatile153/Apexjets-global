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
<script>
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '{{ session('success') }}',
                confirmButtonColor: '#3085d6',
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
    </script>
    <!-- page-banner start -->
    <section class="page-banner pt-xs-60 pt-sm-80 overflow-hidden">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="page-banner__content mb-xs-10 mb-sm-15 mb-md-15 mb-20">
                        <div class="transparent-text">Contact</div>
                        <div class="page-title">
                            <h1>Contact <span>With Us</span></h1>
                        </div>
                    </div>

                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
                        </ol>
                    </nav>
                </div>

                <div class="col-md-6">
                    <div class="page-banner__media mt-xs-30 mt-sm-40">
                        <img src="https://img1.wsimg.com/isteam/ip/a858134b-0ca1-45e4-9924-7f5836b663b5/websitecover-0001.png" class="img-fluid start" alt="Planes">
                        <img src="https://www.apexhotels.co.uk/media/plhjpjql/atcl-rm-tdb-bedroom2-dsc08362.jpg?anchor=center&mode=crop&width=1000&height=500&rnd=132653673916870000" class="img-fluid" alt="Hotels">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- page-banner end -->

    <!-- contact-us start -->
   <section class="contact-us pb-xs-80 pt-xs-80 pt-sm-100 pb-sm-100 pt-md-100 pb-md-100 pt-120 pb-120 overflow-hidden">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="contact-us__content">
                    <h6 class="sub-title fw-500 color-primary text-uppercase mb-sm-15 mb-xs-10 mb-20">
                        <img src="https://youroutright.com/public/assets/img/team-details/badge-line.svg" class="img-fluid mr-10" alt=""> 
                        Contact Us with Ease
                    </h6>
                    <h2 class="title color-d_black mb-sm-15 mb-xs-10 mb-20">Get in Touch</h2>

                    <div class="description font-la">
                        <p>Feel free to connect with us. We are always here to help you with your queries.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="row contact-us__item-wrapper mt-xs-35 mt-sm-40 mt-md-45">
                    <div class="col-sm-6">
                        <div class="contact-us__item mb-40">
                            <div class="contact-us__item-header mb-25 mb-md-20 mb-sm-15 mb-xs-10 d-flex align-items-center">
                                <div class="icon mr-10 color-primary">
                                    <i class="fas fa-map-marker-alt"></i> <!-- Updated icon -->
                                </div>
                                <h5 class="title color-d_black">Head Office Address</h5>
                            </div>

                            <div class="contact-us__item-body font-la">
                                2433, Los Angeles California
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="contact-us__item mb-40">
                            <div class="contact-us__item-header mb-25 mb-md-20 mb-sm-15 mb-xs-10 d-flex align-items-center">
                                <div class="icon mr-10 color-primary">
                                    <i class="fas fa-phone-alt"></i> <!-- Updated icon -->
                                </div>

                                <h5 class="title color-d_black">Call Us</h5>
                            </div>

                            <div class="contact-us__item-body font-la">
                                <ul>
                                    <li><a href="tel:+17862650601">+17862650601</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="contact-us__item mb-40">
                            <div class="contact-us__item-header mb-25 mb-md-20 mb-sm-15 mb-xs-10 d-flex align-items-center">
                                <div class="icon mr-10 color-primary">
                                    <i class="fas fa-envelope"></i> <!-- Updated icon -->
                                </div>

                                <h5 class="title color-d_black">Email Us</h5>
                            </div>

                            <div class="contact-us__item-body font-la">
                                <ul>
                                    <li><a href="mailto:support@apexjets.org">supports@apexjets.org</a></li>

                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <hr class="mt-md-45 mt-sm-30 mt-xs-30 mt-60">
            </div>
        </div>
    </div>
</section>

    <!-- contact-us end -->

    <!-- contact-us form end -->
   <section class="contact-form mb-4 overflow-hidden">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="contact-form pt-3 pb-4 px-3">
                    <div class="contact-form__header mb-4">
                        <h6 class="sub-title fw-500 color-primary text-uppercase mb-3">
                            <img src="https://youroutright.com/public/assets/img/team-details/badge-line.svg" class="img-fluid mr-2" alt="">Need help?
                        </h6>
                        <h3 class="title color-d_black">Contact Us</h3>
                    </div>
                    
                    <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">For Individual</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">For Business</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                            <form id="contact-form-individual" action="" method="post">
                                <input type="hidden" name="_token" value="XP6wbfeTHYTZG3ejoU6oF55eNBDgXYJR6Uud3nE6">
                                <div class="mb-3">
                                    <input type="text" name="name" id="fname" required class="form-control" placeholder="Your Good Name*">
                                </div>
                                <div class="mb-3">
                                    <input type="email" name="email" id="email" required class="form-control" placeholder="Your e-mail">
                                </div>
                                <div class="mb-3">
                                    <select name="lookingFor" id="" required class="form-select">
                                        <option value="" disabled selected>Looking For*</option>
                                        <option value="Marketing Solutions">vailable Products</option>
                                        <option value="Business Marketing Strategy">Health Consultation</option>
                                        <option value="Health Consultation">Marketing Strategies</option>
                                       
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <textarea name="message" class="form-control" placeholder="Your Message"></textarea>
                                </div>
                                <div class="g-recaptcha" data-sitekey="6Lc8ZaQpAAAAAGp-OLgWaLixMFsv_Y-aku9N0Wql"></div>
                                <button type="submit" class="btn btn-primary btn-sm mt-3">Submit Message <i class="far fa-chevron-double-right"></i></button>
                            </form>
                        </div>
                        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                            <form id="contact-form" action="" method="post">
                                <input type="hidden" name="_token" value="XP6wbfeTHYTZG3ejoU6oF55eNBDgXYJR6Uud3nE6">
                                <div class="mb-3">
                                    <input type="text" name="name" id="fname" required class="form-control" placeholder="Your Good Name*">
                                </div>
                                <div class="mb-3">
                                    <input type="email" name="email" id="email" required class="form-control" placeholder="Your business e-mail*">
                                </div>
                                <div class="mb-3">
                                    <select name="businessType" id="" required class="form-select">
                                        <option value="" disabled selected>Your Business Type*</option>
                                        <option value="Startup">Startup</option>
                                        <option value="Growing">Growing</option>
                                        <option value="Enterprise">Enterprise</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <input type="number" name="expenses" class="form-control" placeholder="Average monthly business expenses in dollar $">
                                </div>
                                <div class="mb-3">
                                    <select name="lookingFor" id="" required class="form-select">
                                        <option value="" disabled selected>Looking for*</option>
                                        <option value="Accounting and Tax Consultation">Online Products</option>
                                        <option value="Website and application consultation">Adverts</option>
                                        <option value="Business and marketing strategy">Branding and Marketing</option>
                                        <option value="Cyber security solutions">Human Resources Management</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <textarea name="message" class="form-control" placeholder="Your Message"></textarea>
                                </div>
                                <div class="g-recaptcha" data-sitekey="6Lc8ZaQpAAAAAGp-OLgWaLixMFsv_Y-aku9N0Wql"></div>
                                <button type="submit" class="btn btn-primary btn-sm mt-3">Submit Message <i class="far fa-chevron-double-right"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
          <div class="col-md-6">
    <img src="https://i.ytimg.com/vi/PoCaK63zKXk/maxresdefault.jpg" alt="Map Image" width="100%" height="100%" style="border:0;">
</div>

        </div>
    </div>
</section>

    <!-- contact-us form end -->

    <!-- cta start -->

    <!-- cta start -->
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
