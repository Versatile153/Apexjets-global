@extends("layouts.app")

@section("content")

    <!-- page-banner start -->
    <section class="page-banner pt-xs-60 pt-sm-80 overflow-hidden">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="page-banner__content mb-xs-10 mb-sm-15 mb-md-15 mb-20">
                        <div class="transparent-text">Terms</div>
                        <div class="page-title">
                            <h1>Our <span>Terms and Conditions</span></h1>
                        </div>
                    </div>

                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Terms and Conditions</li>
                        </ol>
                    </nav>
                </div>

                <div class="col-md-6">
                    <div class="page-banner__media mt-xs-30 mt-sm-40">
                        <img src="https://youroutright.com/public/assets/img/page-banner/page-banner-start.svg"
                            class="img-fluid start" alt="">
                        <img src="https://s3-prod.adage.com/s3fs-public/20190422_Miguel-Patricio_Kraft_3x2.jpg" class="img-fluid"
                            alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- page-banner end -->

    <!-- our-company start -->
   <section class="our-company pt-xs-80 pb-xs-80 pt-sm-100 pb-sm-100 pt-md-100 pb-md-100 pt-120 pb-120 overflow-hidden">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <h1>Terms and Conditions</h1>
                <p class="pb-3">
                    Welcome to Apex Jet Global, a leading provider of flight booking services (the "Site"). Please read these terms and conditions carefully before using the Site. By accessing or using the Site, you agree to be bound by these terms and conditions.
                </p>
                <h3>
                    <i class="bi bi-gear"></i> Intellectual Property:
                </h3>
                <p class="py-2">
                    All content on the Site, including text, graphics, logos, images, software, and flight-related services, is the property of Apex Jet Global or its licensors and is protected by intellectual property laws. You may not use, reproduce, modify, distribute, or display any content from the Site without prior written consent.
                </p>
                <h3>
                    <i class="bi bi-pc-display-horizontal"></i> Use of the Site:
                </h3>
                <p>
                    You agree to use the Site for lawful purposes and in compliance with all applicable laws and regulations. You may not engage in any activity that disrupts or interferes with the functioning of the Site or its services.
                </p>

                <h3 class="pt-3">
                    <i class="bi bi-shield-lock"></i> Privacy Policy:
                </h3>
                <p class="pt-2 pb-3">
                    Your privacy is important to us. Please review our Privacy Policy to understand how we collect, use, and protect your personal information when you use the Site.
                </p>
                <h3>
                    <i class="bi bi-link-45deg"></i> Third-Party Links:
                </h3>
                <p class="pt-2 pb-3">
                    The Site may contain links to third-party websites or resources. Apex Jet Global is not responsible for the content, accuracy, or availability of these websites. The inclusion of any links does not imply endorsement or affiliation.
                </p>
                <h3>
                    <i class="bi bi-x-circle"></i> Disclaimer of Warranties:
                </h3>
                <p class="pt-2 pb-3">
                    The information and services provided on the Site are for general informational purposes only. While we strive to keep the information up to date and accurate, we make no warranties or representations of any kind, express or implied, about the completeness, accuracy, reliability, suitability, or availability with respect to the Site or the information, products, services, or related graphics contained on the Site.
                </p>
                <h3>
                    <i class="bi bi-slash-circle"></i> Limitation of Liability:
                </h3>
                <p class="pt-2 pb-3">
                    In no event shall Apex Jet Global be liable for any direct, indirect, incidental, consequential, or special damages arising out of or in connection with your use of the Site or the information, products, or services provided on the Site.
                </p>
                <h3>
                    <i class="bi bi-pencil-square"></i> Changes to Terms and Conditions:
                </h3>
                <p class="pt-2 pb-3">
                    Apex Jet Global reserves the right to modify or update these terms and conditions at any time without prior notice. It is your responsibility to review these terms and conditions periodically.
                </p>
                <h3>
                    <i class="bi bi-house-door"></i> Governing Law:
                </h3>
                <p class="pt-2 pb-3">
                    These terms and conditions shall be governed by and construed in accordance with the laws of [Jurisdiction]. Any dispute arising out of or in connection with these terms and conditions shall be subject to the exclusive jurisdiction of the courts of [Jurisdiction].
                </p>
            </div>
        </div>
    </div>
</section>

    <!-- our-company end -->

    <div class="testimonial-bg" style="background-image: url(https://youroutright.com/public/assets/img/about/testimonial-bg.png);">
        <!-- testimonial start -->
        <!-- testimonial end -->

    </div>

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
