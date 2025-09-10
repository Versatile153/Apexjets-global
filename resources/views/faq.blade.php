@extends('layouts.app')

@section('content')

        <!-- page-banner start -->
    <section class="page-banner pt-xs-60 pt-sm-80 overflow-hidden">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="page-banner__content mb-xs-10 mb-sm-15 mb-md-15 mb-20">
                        <div class="transparent-text">Details</div>
                        <div class="page-title">
                            <h1>Company <span>FAQs</span></h1>
                        </div>
                    </div>

                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">FAQs</li>
                        </ol>
                    </nav>
                </div>

                <div class="col-md-6">
                    <div class="page-banner__media mt-xs-30 mt-sm-40">
                        <img src="https://youroutright.com/public/assets/img/page-banner/page-banner-start.svg"
                            class="img-fluid start" alt="">
                        <img src="https://apexaviationadvisors.com/wp-content/uploads/2024/10/Charter_Membership_Program_Img.jpg" class="img-fluid"
                            alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- page-banner end -->

    <!-- team-area start -->
    <section class="blog pb-xs-80 pt-xs-80 pt-sm-100 pb-sm-100 pt-md-100 pb-md-100 pt-120 pb-120 overflow-hidden">
    <div class="container">
        <div class="row" data-sticky_parent>
            <div class="col-xl-8" data-sticky_column>
                <div class="blog-item blog-standard blog-post-details">
                    <div class="blog-featured-thumb mb-xs-30 mb-sm-30 mb-md-35 mb-lg-40 mb-40">
                        <div class="media overflow-hidden">
                            <img src="https://youroutright.com/public/uploads/images/post/1728661972.webp" class="img-fluid" alt="">
                        </div>
                    </div>

                   <div class="content pr-sm-25 pr-xs-15 pl-xs-15 pl-sm-25 pr-xs-15 pr-30 pl-30 pb-xs-25 pb-sm-30 pb-40">
    <div class="post-meta mb-10">
        <a href="blog-details.html"><i class="fas fa-user"></i> By Admin</a>
        <a href="blog-details.html"><i class="fas fa-tags"></i> About Apex Jet Global</a>
        <a href="blog-details.html"><i class="far fa-clock"></i> 01 Jun, 2023</a>
        <a href="blog-details.html"><i class="far fa-eye"></i> 393 Views</a>
    </div>

    <h3>Frequently Asked Questions (FAQs)</h3>

    <h3><span style="font-size:20px;">1. What is Apex Jet Global and how does it work?</span></h3>
    <p>Apex Jet Global is an international flight booking company that allows customers to easily book flights to various destinations around the world. Our platform connects travelers with airlines, offering flight schedules, pricing options, and seamless booking experiences online. You can book flights, manage your bookings, and enjoy various travel services all in one place.</p>

    <h3><span style="font-size:20px;">2. How do I book a flight with Apex Jet Global?</span></h3>
    <p>Booking a flight is simple:
    <ol>
        <li>Visit our website or mobile app</li>
        <li>Enter your departure and destination cities, along with your travel dates</li>
        <li>Choose from a list of available flights and select your preferred option</li>
        <li>Fill in your details and payment information</li>
        <li>Confirm and pay for your booking</li>
    </ol>
    Once your booking is confirmed, you will receive an email with your flight details and booking reference.</p>

    <h3><span style="font-size:20px;">3. What payment methods do you accept?</span></h3>
    <p>Apex Jet Global accepts a variety of payment methods including:
    <ul>
        <li>Credit and Debit Cards (Visa, MasterCard, American Express)</li>
        <li>PayPal</li>
        <li>Bank Transfers (where applicable)</li>
        <li>Mobile Payment Options</li>
    </ul>
    All payments are securely processed to ensure your information is safe.</p>

    <h3><span style="font-size:20px;">4. Can I change or cancel my flight booking?</span></h3>
    <p>Yes, you can modify or cancel your flight booking, but this may depend on the airline’s policies and the type of ticket purchased. Please visit our website to check the cancellation and change policies for your specific booking. Any changes or cancellations may incur additional fees.</p>

    <h3><span style="font-size:20px;">5. Are there any special discounts or offers available?</span></h3>
    <p>We regularly offer special discounts and promotions on flight bookings, especially during holidays or festive seasons. Be sure to subscribe to our newsletter and follow us on social media to stay updated on the latest offers and deals.</p>

    <h3><span style="font-size:20px;">6. How can I find the best deals on flights?</span></h3>
    <p>To find the best flight deals, we recommend:
    <ul>
        <li>Booking your flight in advance to secure lower prices</li>
        <li>Being flexible with your travel dates to compare prices</li>
        <li>Using our price alert feature to monitor fare changes</li>
        <li>Checking for special promotions or discounts on our website</li>
    </ul>
    These tips can help you get the best value for your flights.</p>

    <h3><span style="font-size:20px;">7. How can I contact Apex Jet Global for support?</span></h3>
    <p>If you need assistance with booking, cancellations, or any other inquiries, you can contact our support team:
    <ul>
        <li>Phone: +1-800-123-4567</li>
        <li>Email: support@apexjetglobal.com</li>
        <li>Live Chat: Available on our website</li>
    </ul>
    Our team is available 24/7 to help you with any questions or concerns.</p>
</div>

                </div>
            </div>
        </div>
    </div>
</section>

    <!-- team-area end -->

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