
    @extends("layouts.app")

@section("content")
<link rel="stylesheet" href="https://youroutright.com/assets/css/custom.css">

    <!-- banner-home start -->
    <section class="banner-home overflow-hidden pt-lg-100 pt-md-90 pt-sm-80 pt-xs-70">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-6">
                    <div class="banner-home__content pb-lg-60 pb-md-50 pb-sm-45 pb-xs-80">
                        <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Banner Animation</title>
    <style>
        /* Inline CSS */

    @media (min-width: 1200px) {
                .banner-home .row{
            margin-top: -110px;
        }
}
@media (max-width: 1199px) {
    .banner-home:before {
        bottom: -110px;
    }
}
        .ms-header__title {
  flex: 1 1 100%;
  width: 100%;
  text-align: left;
  font-size: 3.75rem;
  font-weight: bold;
  color: #fff;
  text-shadow: 0px 0px 2px rgba(0, 0, 0, 0.4);
}
        .ms-slider {
  display: inline-block;
  height: 1.5em;
  overflow: hidden;
  vertical-align: middle;
  -webkit-mask-image: linear-gradient(transparent, white, white, white, transparent);
          mask-image: linear-gradient(transparent, white, white, white, transparent);
  mask-type: luminance;
  mask-mode: alpha;
}
.ms-slider__words {
  display: inline-block;
  margin: 0;
  padding: 0;
  list-style: none;
  -webkit-animation-name: wordSlider;
          animation-name: wordSlider;
  -webkit-animation-timing-function: ease-out;
          animation-timing-function: ease-out;
  -webkit-animation-iteration-count: infinite;
          animation-iteration-count: infinite;
  -webkit-animation-duration: 7s;
          animation-duration: 7s;
}
.ms-slider__word {
  display: block;
  line-height: 1.3em;
  text-align: left;
}

@-webkit-keyframes wordSlider {
  0%, 27% {
    transform: translateY(0%);
  }
  33%, 60% {
    transform: translateY(-25%);
  }
  66%, 93% {
    transform: translateY(-50%);
  }
  100% {
    transform: translateY(-75%);
  }
}

@keyframes wordSlider {
  0%, 27% {
    transform: translateY(0%);
  }
  33%, 60% {
    transform: translateY(-25%);
  }
  66%, 93% {
    transform: translateY(-50%);
  }
  100% {
    transform: translateY(-75%);
  }
}

.main-div {
    display: flex;
    padding-left: 5px;
}
.text_contain{
  display:flex;
  align-items:center;
  font-size:30px;
  font-weight: 600;
}
.main-div .animet-text {
    margin: 0;
    height: 40px;
    line-height: 40px;
    overflow: hidden;
    padding: 0;
}

.animet-text li {
    list-style: none;
    color: #fff;
    font-size: 30px;
    font-weight: 600;
    position: relative;
    top: 0;
    animation: slide 12s steps(4) infinite;
}

@keyframes slide {
    100% {
        top: -160px;
    }
}

.animet-text li span {
    position: relative;
    margin: 5px 0;
    line-height: 30px;
}

.animet-text li span::after {
    content: "";
    position: absolute;
    left: 0;
    height: 40px;
    width: 100%;
    background: #04213f;
    border-left: 3px solid #fff;
    animation: typing 3s steps(10)  infinite;
}

.ms_text_animate{
    background-image: url('public/assets/img/banner/business11.gif');
	background-size: cover;
	color: white;
	-moz-background-clip: text;
	-webkit-background-clip: text;
	text-transform: uppercase;
}

@keyframes typing {
    40%,
    60% {
        left: calc(100% + 0px);
    }
    100% {
        left: 0;
    }
}

@media (max-width: 400px){
    .theme-btn i {
        font-size: 12px;
        margin-left: 3px;
    }

}

@media (max-width: 575px){
    .ms-header__title{
        text-align:left;
    }
    
    .progress-bar__wrapper .single-progress-bar .progress-bar .placeholder{
        margin-left: -55px;
    }
}
.logo {
            font-size: 60px;
            font-weight: bold;
            font-family: 'Arial', sans-serif;
            text-transform: uppercase;
            color: #222;
            letter-spacing: 4px;
            text-shadow: 5px 5px 15px rgba(0, 0, 0, 0.3);
            padding: 20px;
        }

    </style>
</head>
<body>

<h6 class="sub-title color-white mb-20 mb-sm-15 mb-xs-10 d-inline-block">Welcome 
                            <span style="color: #f26a00;">to</span>
                        </h6>

<script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script></body>
</html>

                        <h1 class="ms-header__title color-white fw-bold mb-20 mb-sm-15 mb-xs-10">
                            <div class="ms-slider">
                              <ul class="ms-slider__words">
                                <li class="ms-slider__word">Apex</li>
                                <li class="ms-slider__word">Trusted</li>
                                <li class="ms-slider__word">Tested</li>
                                <!--infinte Scroll-->
                                <li class="ms-slider__word">Your</li>
                              </ul>
                            </div> 
                            
                        <span class="ms_text_animate"></span>    
                        
                        </h1>

                        <div class="description font-la color-white mb-45 mb-md-30 mb-sm-25 mb-xs-20">
    <span class="text_contain">
        <div class="main-div">
            <ul class="animet-text">
    <li><span>Seamless Flight Booking</span></li>
    <li><span>Affordable Airfare Deals</span></li>
    <li><span>24/7 Travel Assistance</span></li>
    <li><span>Luxury & Budget Travel Options</span></li>
    <li><span>Global Flight Connectivity</span></li>
    <li><span>Fast & Secure Reservations</span></li>
    <li><span>Exclusive Business Class Offers</span></li>
    <li><span>Hassle-Free Ticketing Process</span></li>
    <li><span>Flexible Booking & Cancellations</span></li>
    <li><span>Tailored Travel Experiences</span></li>
    <li><span>Trusted Airline Partnerships</span></li>
    <li><span>Special Discounts for Frequent Flyers</span></li>
    <li><span>Personalized Travel Packages</span></li>
    <li><span>Optimized Flight Routes</span></li>
</ul>


        </div>
    </span>
</div>
    <!-- Font Awesome CDN Link -->


<div class="theme-btn__wrapper d-flex flex-sm-wrap">
    <a href="{{ Auth::check() ? '/home' : '/register' }}" class="theme-btn fw-600 btn-red">
    {{ Auth::check() ? 'Dashboard' : 'Get Started' }} 
    <i class="fas fa-chevron-double-right"></i>
</a>

    <a href="/digital/products" class="theme-btn fw-600 btn-red">Book Now <i class="fas fa-chevron-double-right"></i></a>
</div>


                    </div>

                </div>

                <div class="col-xl-6 d-xl-block d-none">
                    <div class="banner-home__media">
                        <img src="https://www.shutterstock.com/image-photo/portrait-successful-business-woman-suit-600nw-2468636115.jpg"
                            class="img-fluid start" alt="">
                        <img src="https://apexjet.aero/wp-content/uploads/2019/11/N411BL-King-Air-200.jpg" class="img-fluid mt-5" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- banner-home end -->
     
        <!-- company-skill start -->
  <section class="company-skill pb-xs-80 pt-xs-80 pt-sm-100 pb-sm-100 pt-md-100 pb-md-100 pt-120 pb-130 overflow-hidden">
    <div class="container">
        <div class="row">
            <div class="col-xl-6">
                <div class="company-skill__content">
                    <span class="sub-title d-block fw-500 color-primary text-uppercase mb-sm-10 mb-xs-5 mb-md-15 mb-20">
                        <img src="https://youroutright.com/public/assets/img/team-details/badge-line.svg" class="img-fluid mr-10" alt=""> Your Trusted Travel Partner
                    </span>
                    <h2 class="title color-pd_black mb-25 mb-xs-10 mb-sm-15">
                        Elevating Your Travel Experience  
                        <span>Seamless Flight Bookings, Anytime, Anywhere!</span>
                    </h2>

                    <div class="description font-la">
                        <p>Apex Jet Global simplifies flight booking by providing a seamless experience for travelers worldwide. Whether you need a last-minute ticket or a well-planned trip, we connect you to top airlines with the best deals. Book your flights hassle-free and enjoy smooth, reliable travel!</p>
                    </div>
                    <div class="progress-bar__wrapper mt-40 mt-sm-35 mt-xs-30">
                        <div class="single-progress-bar mb-30">
                            <h6 class="title color-d_black mb-10">Global Airline Connectivity</h6>
                            <div class="progress">
                                <div class="progress-bar" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="max-width: 100%">
                                    <span class="placeholder" style="left: 100%">100%</span>
                                </div>
                            </div>
                        </div>

                        <div class="single-progress-bar mb-30">
                            <h6 class="title color-d_black mb-10">Fast & Secure Booking</h6>
                            <div class="progress">
                                <div class="progress-bar" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="max-width: 100%">
                                    <span class="placeholder" style="left: 100%">100%</span>
                                </div>
                            </div>
                        </div>

                        <div class="single-progress-bar mb-30">
                            <h6 class="title color-d_black mb-10">Flexible Travel Options</h6>
                            <div class="progress">
                                <div class="progress-bar" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="max-width: 100%">
                                    <span class="placeholder" style="left: 100%">100%</span>
                                </div>
                            </div>
                        </div>
                        <div class="single-progress-bar mb-30">
                            <h6 class="title color-d_black mb-10">Affordable Airfare Deals</h6>
                            <div class="progress">
                                <div class="progress-bar" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="max-width: 100%">
                                    <span class="placeholder" style="left: 100%">100%</span>
                                </div>
                            </div>
                        </div>
                        <div class="single-progress-bar mb-30">
                            <h6 class="title color-d_black mb-10">24/7 Customer Support</h6>
                            <div class="progress">
                                <div class="progress-bar" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="max-width: 100%">
                                    <span class="placeholder" style="left: 100%">100%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="company-skill__media-wrapper d-flex flex-column mt-lg-60 mt-md-50 mt-sm-45 mt-xs-40 align-items-center">
                    <div class="company-skill__media">
                        <img src="https://sp-ao.shortpixel.ai/client/q_glossy,ret_img,w_700/https://apexjet.aero/wp-content/uploads/2019/11/apex-jet-center-cabin-louisiana-700x441.jpeg" alt="Apex Jet Global - Flight Booking" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- company-skill end -->
    <!-- counter-area start -->
   <div class="counter-area pb-xs-80 pb-sm-40 pb-md-60 pb-lg-60 pb-xl-40 pb-100 overflow-hidden">
    <div class="container">
        <div class="row mb-minus-30">
            <div class="col-xl-3 col-lg-4 col-sm-6">
                <div class="counter-area__item d-flex align-items-center">
                    <div class="icon color-primary">
                        <i style="color: #225982" class="icon-growth"></i>
                    </div>

                    <div class="text text-center">
                        <div class="number fw-600 color-primary"><span class="counter">20,000</span>+</div>
                        <div class="description font-la">Successful Transactions</div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-sm-6">
                <div class="counter-area__item d-flex align-items-center">
                    <div class="icon color-primary">
                        <i style="color: #225982" class="icon-secure"></i>
                    </div>

                    <div class="text text-center">
                        <div class="number fw-600 color-primary"><span class="counter">99</span>%</div>
                        <div class="description font-la">Secure Payments</div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-sm-6">
                <div class="counter-area__item d-flex align-items-center">
                    <div class="icon color-primary">
                        <img class="px-3" src="https://youroutright.com/public/assets/img/about-icon/icons8-customer-support-100.png" alt="">
                    </div>

                    <div class="text text-center">
                        <div class="number fw-600 color-primary"><span class="counter">150</span>+</div>
                        <div class="description font-la">Support Team Members</div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-sm-6">
                <div class="counter-area__item d-flex align-items-center">
                    <div class="icon color-primary">
                        <i style="color: #225982" class="icon-globe"></i>
                    </div>

                    <div class="text text-center">
                        <div class="number fw-600 color-primary"><span class="counter">50</span>+</div>
                        <div class="description font-la">Countries Served</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- counter-area end -->
        <!-- our-portfolio-home start -->
   <section class="our-portfolio-home pb-xs-80 pt-xs-80 pt-sm-100 pb-sm-100 pt-md-100 pb-md-100 pt-2 overflow-hidden">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-12">
                <div class="our-portfolio-home__content text-center mb-60 mb-sm-50 mb-xs-40">
                    <span class="sub-title fw-500 text-uppercase mb-sm-10 mb-xs-5 mb-15 d-block color-red">
                        <img src="https://lh5.googleusercontent.com/proxy/fX5QPxey6NzherfzopDruiakyryn__Wv3poKeLC_Y_GhSbDCuYWlr-j1nj7GPSxLj5KRb9LB2ZOcsWAwuqx0YjXyAZVsGMfgYLwNy3tSeWvjXyRtcpDcYQ" class="img-fluid mr-10" alt="">
                        Safe, Fast & Reliable
                    </span>
                    <h2 class="title color-pd_black">Apex Jet Global</h2>
                </div>
            </div>
        </div>

        <div class="row mb-minus-30">
            <div class="col-xl-4 col-md-6 col-12">
                <div class="our-portfolio-home__item mb-30">
                    <div class="featured-thumb">
                        <div class="media overflow-hidden">
                            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT3h8pASyz8puAO6LQZHSKHOFW_ql_qwwYPkg&s" class="img-fluid" alt="Private Jet Booking">
                        </div>
                    </div>
                    <div class="content d-flex flex-row">
                        <div class="left">
                            <div class="post-author mb-5 mb-xs-5 text-uppercase">
                                <a href="">Private Jet Charters</a>
                            </div>
                            <h5 class="color-pd_black mb-15 mb-xs-10"><a href="service-details.html">Luxury & Comfort</a></h5>
                            <div class="description font-la">
                                <p>Book a private jet for business or leisure with Apex Jet Global and enjoy seamless luxury travel with top-tier service.</p>
                            </div>
                        </div>
                        <div class="btn-link-share">
                            <a href="" class="theme-btn color-pd_black" style="background-image: url(https://sp-ao.shortpixel.ai/client/q_glossy,ret_img,w_700/https://apexjet.aero/wp-content/uploads/2019/11/apex-jet-center-cabin-louisiana-700x441.jpeg)">View Details <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6 col-12">
                <div class="our-portfolio-home__item mb-30">
                    <div class="featured-thumb">
                        <div class="media overflow-hidden">
                            <img src="https://apexjet.aero/wp-content/uploads/2019/11/N411BL-King-Air-200.jpg" class="img-fluid" alt="Commercial Flight Booking">
                        </div>
                    </div>
                    <div class="content d-flex flex-row">
                        <div class="left">
                            <div class="post-author mb-5 mb-xs-5 text-uppercase">
                                <a href="">Commercial Flights</a>
                            </div>
                            <h5 class="color-pd_black mb-15 mb-xs-10"><a href="service-details.html">Seamless Ticketing</a></h5>
                            <div class="description font-la">
                                <p>We provide the best deals on commercial flight bookings, ensuring a smooth and hassle-free travel experience.</p>
                            </div>
                        </div>
                        <div class="btn-link-share">
                            <a href="" class="theme-btn color-pd_black" style="background-image: url(https://d8a6qj9sir70y.cloudfront.net/media/irckzmvl/atcl-city-king-rm-433-23014m003.jpg?mode=crop&width=768&height=511)">View Details <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6 col-12">
                <div class="our-portfolio-home__item mb-30">
                    <div class="featured-thumb">
                        <div class="media overflow-hidden">
                            <img src="https://d8a6qj9sir70y.cloudfront.net/media/3fmjokrm/atcl-city-king-rm-433-23014m001.jpg?mode=crop&width=1000&height=666" class="img-fluid" alt="Cargo & Logistics">
                        </div>
                    </div>
                    <div class="content d-flex flex-row">
                        <div class="left">
                            <div class="post-author mb-5 mb-xs-5 text-uppercase">
                                <a href="">Cargo & Logistics</a>
                            </div>
                            <h5 class="color-pd_black mb-15 mb-xs-10"><a href="service-details.html">Safe & Timely Delivery</a></h5>
                            <div class="description font-la">
                                <p>Our air cargo services ensure fast, secure, and cost-effective delivery of goods worldwide.</p>
                            </div>
                        </div>
                        <div class="btn-link-share">
                            <a href="" class="theme-btn color-pd_black" style="background-image: url(https://images.getaroom-cdn.com/image/upload/s--mrphwJDO--/c_limit,e_improve,fl_lossy.immutable_cache,h_460,q_auto:good,w_460/v1688240955/621d9c1fcad5e45144f6d3fdf6ce41dfc2f04b3b?atc=e7cd1cfa)">View Details <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="our-portfolio-home__read-more text-center mt-50 mt-md-40 mt-sm-35 mt-xs-30">
                    <a href="" class="theme-btn btn-border">Visit Services <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>


    <!-- our-portfolio-home end -->
        <!-- can-help start -->
      <section
    class="can-help can-help-home-1 pb-xs-80 pt-xs-80 pt-sm-100 pb-sm-100 pt-md-100 pb-md-100 pt-120 pb-120 overflow-hidden">
    <div class="can-help-background"
        style="background-image: url(https://apexjetglobal.com/public/assets/img/home/can-help-background.png)">
    </div>
    <div class="container">
        <div class="row">
            <div class="col-xl-7">
                <div class="can-help__content mb-sm-40 mb-xs-40 mb-md-45 mb-lg-50">
                    <h2 class="title color-white mb-sm-15 mb-xs-10 mb-20">Apex Jet Global </h2>

                    <div class="description font-la mb-md-25 mb-sm-25 mb-xs-20 mb-lg-30 mb-40 color-white">
                        <p> Apex Jet Global specializes in hassle-free flight bookings, private jet charters, and premium travel experiences worldwide. Whether for business or leisure, we provide seamless travel solutions to get you to your destination with comfort and efficiency.</p>
                    </div>

                    <div class="can-help__content-btn-group d-flex flex-column flex-sm-row">
                        <div class="contact-box theme-btn flex-column flex-md-row align-items-md-center">
                            <div class="icon color-red">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div class="text">
                                <span class="font-la mb-10 d-block fw-500 color-white">Call Us</span>
                                <h5 class="fw-500 color-white">+1-800-555-0199</h5>
                            </div>
                        </div>

                        <div class="contact-box theme-btn flex-column flex-md-row align-items-md-center">
                            <div class="icon color-red">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="text">
                                <span class="font-la mb-10 d-block fw-500 color-white">Email Us</span>
                                <h5 class="fw-500 color-white">support@apexjetglobal.com</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-5">
                <div
                    class="contact-form pt-md-30 pt-sm-25 pt-xs-20 pb-md-40 pb-sm-35 pb-xs-30 pt-xl-30 pb-xl-50 pt-45 pr-xl-50 pl-md-40 pl-sm-30 pl-xs-25 pr-md-40 pr-sm-30 pr-xs-25 pl-xl-50 pr-85 pb-60 pl-85">
                    <div class="contact-form__header mb-sm-35 mb-xs-30 mb-40">
                        <h6 class="sub-title fw-500 color-red text-uppercase mb-15"><img
                                src="https://apexjetglobal.com/public/assets/img/home/line.svg" class="img-fluid mr-10"
                                alt=""> Get in Touch Today!</h6>
                        <h3 class="title color-d_black">Send Us a Message</h3>
                    </div>

                    <form action="https://apexjetglobal.com/send-message" method="POST">
                        <input type="hidden" name="_token" value="your-csrf-token">
                        <div class="single-personal-info">
                            <input type="text" name="name" required placeholder="Full Name">
                        </div>
                        <div class="single-personal-info">
                            <input type="email" name="email" required placeholder="Email Address">
                        </div>

                        <div class="single-personal-info">
                            <textarea name="message" placeholder="Your Message"></textarea>
                        </div>
                        <div class="g-recaptcha" data-sitekey="your-site-key"></div>

                        <button type="submit" class="theme-btn btn-sm btn-red">Send Message <i
                                class="fas fa-paper-plane"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

   <section class="company-skill pt-xs-80 pb-xs-80 pt-sm-100 pt-md-100 pb-50 overflow-hidden">
    <div class="container">
        <div class="row">
            <div class="col-xl-6">
                <div class="company-skill__content">
                    <span class="sub-title d-block fw-500 color-primary text-uppercase mb-sm-10 mb-xs-5 mb-md-15 mb-20">
                        <img src="https://youroutright.com/public/assets/img/team-details/badge-line.svg" class="img-fluid me-2" alt="">
                        Our Core Principles
                    </span>
                    <h2 class="title color-pd_black mb-25 mb-xs-10 mb-sm-15">
                        Fly High, Travel Smart, Experience Excellence
                        <span>Our Commitment to Your Journey!</span>
                    </h2>

                    <div class="description font-la">
                        <p>
                            <i class="bi bi-check-circle me-2 color-success"></i>
                            At <strong>Apex Jet Global</strong>, we are revolutionizing air travel by offering seamless flight booking services. Our platform allows users to book flights easily, find the best deals, and travel to their desired destinations with ease. We are dedicated to providing convenience and efficiency for every traveler.
                        </p>
                        <p>
                            <i class="bi bi-check-circle me-2 color-success"></i>
                            <strong>Apex Jet Global</strong> connects travelers with the world’s leading airlines, offering a wide range of flight options to both domestic and international destinations. Whether you’re traveling for business or leisure, our platform ensures you get the best prices and exceptional service.
                        </p>
                        <p>
                            <i class="bi bi-check-circle me-2 color-success"></i>
                            With a commitment to innovation and customer satisfaction, we are making air travel easier, faster, and more accessible for everyone.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="company-skill__media-wrapper d-flex flex-column mt-lg-60 mt-md-50 mt-sm-45 mt-xs-40 align-items-center">
                    <div class="company-skill__media">
                        <img src="https://d8a6qj9sir70y.cloudfront.net/media/tntjorqw/atcl-master-suite-rm-548-23014t003.jpg?mode=crop&width=1000&height=666" alt="Apex Jet Global" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- company-skill end -->
    <!-- work-process start -->
  <section class="work-process work-process-home bg-dark_red pb-xs-80 pb-sm-100 pb-md-100 pb-120 overflow-hidden">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="pricing__content mb-60 mb-sm-40 mb-xs-30 text-center">
                    <span class="sub-title d-block fw-500 color-red text-uppercase mb-sm-10 mb-xs-5 mb-15">
                        <img src="https://youroutright.com/public/assets/img/home/line.svg" class="img-fluid mr-10" alt="">
                        Connect to Fly & Explore
                    </span>
                    <h2 class="title color-pd_black">Book, Travel & Experience the World</h2>
                </div>
            </div>
        </div>

        <div class="row mb-minus-30 last_no_bullet">
            <div class="col-xl-3 col-lg-4 col-sm-6">
                <div class="work-process__item work-process__item-two mb-30 text-center">
                    <div class="icon-wrapper d-flex">
                        <div class="icon">
                            <i class="fas fa-plane-departure"></i> <!-- Updated Icon for Booking -->
                        </div>
                        <button class="theme-btn color-pd_black"
                            style="background-image: url(https://youroutright.com/public/assets/img/home/theme-btn-overly-1.png)">
                            Book Your Flight
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-sm-6">
                <div class="work-process__item work-process__item-two mb-30 text-center">
                    <div class="icon-wrapper d-flex">
                        <div class="icon">
                            <i class="fas fa-calendar-check"></i> <!-- Updated Icon for Scheduling -->
                        </div>
                        <button class="theme-btn color-pd_black"
                            style="background-image: url(https://youroutright.com/public/assets/img/home/theme-btn-overly-1.png)">
                            Choose Your Travel Dates
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-sm-6">
                <div class="work-process__item work-process__item-two mb-30 text-center">
                    <div class="icon-wrapper d-flex">
                        <div class="icon">
                            <i class="fas fa-users"></i> <!-- Updated Icon for Group Booking -->
                        </div>
                        <button class="theme-btn color-pd_black"
                            style="background-image: url(https://youroutright.com/public/assets/img/home/theme-btn-overly-1.png)">
                            Manage Group Bookings
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-sm-6">
                <div class="work-process__item work-process__item-two mb-30 text-center">
                    <div class="icon-wrapper d-flex">
                        <div class="icon">
                            <i class="fas fa-hand-holding-usd"></i> <!-- Updated Icon for Payment -->
                        </div>
                        <button class="theme-btn color-pd_black"
                            style="background-image: url(https://youroutright.com/public/assets/img/home/theme-btn-overly-1.png)">
                            Pay & Confirm Booking
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


  <section class="blog-news pb-xs-80 pt-xs-80 pt-sm-100 pb-sm-100 pt-md-100 pb-md-100 pt-120 pb-130 overflow-hidden">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-12">
                <div class="blog-news__content text-center">
                    <span class="sub-title fw-500 text-uppercase mb-sm-10 mb-xs-5 mb-15 d-block color-blue">
                        <img src="https://youroutright.com/public/assets/img/home/line.svg" class="img-fluid mr-10" alt=""> Stay Updated with Us
                    </span>
                    <h2 class="title color-d_black">Latest Flight Updates & Travel News</h2>
                </div>
            </div>
        </div>

        <div class="blog-news__bottom mt-60 mt-sm-50 mt-xs-40">
            <div class="row mb-minus-30">
                <div class="col-xl-4 col-md-6 col-12">
                    <div class="blog-item blog-item-three mb-30">
                        <div class="blog-featured-thumb mb-xs-30 mb-sm-30 mb-md-35 mb-lg-40 mb-50">
                            <a href="#">
                                <div class="media overflow-hidden">
                                    <img src="https://media.istockphoto.com/id/1371934584/photo/portrait-of-a-confident-mature-businesswoman-working-in-a-modern-office.jpg?s=612x612&w=0&k=20&c=NF_IO6IEXY3HifRIhRqP0KDFJFdlFwaMwo3zfOOvKnQ=" class="img-fluid" alt="">
                                </div>
                            </a>
                            <div class="date">
                                <span>05</span>
                                <span>Sep</span>
                                <span>2025</span>
                            </div>
                        </div>
                        <div class="content pr-sm-25 pl-sm-25 pr-30 pb-30 pl-30">
                            <div class="post-author mb-5">
                                <a href="javascript:void(0);">Flight Updates</a>
                            </div>
                            <h4><a href="">New Routes for Expanding Your Travel</a></h4>
                            <div class="btn-link-share mt-15">
                                <a href="" class="theme-btn btn-border">Read More <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6 col-12">
                    <div class="blog-item blog-item-three mb-30">
                        <div class="blog-featured-thumb mb-xs-30 mb-sm-30 mb-md-35 mb-lg-40 mb-50">
                            <a href="">
                                <div class="media overflow-hidden">
                                    <img src="https://i.pinimg.com/736x/1b/68/86/1b68864240e96f3753e2386a40c0cfc8.jpg" class="img-fluid" alt="">
                                </div>
                            </a>
                            <div class="date">
                                <span>10</span>
                                <span>Sep</span>
                                <span>2025</span>
                            </div>
                        </div>
                        <div class="content pr-sm-25 pl-sm-25 pr-30 pb-30 pl-30">
                            <div class="post-author mb-5">
                                <a href="javascript:void(0);">Travel Tips</a>
                            </div>
                            <h4><a href="">Maximize Your Travel Experience</a></h4>
                            <div class="btn-link-share mt-15">
                                <a href="" class="theme-btn btn-border">Read More <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6 col-12">
                    <div class="blog-item blog-item-three mb-30">
                        <div class="blog-featured-thumb mb-xs-30 mb-sm-30 mb-md-35 mb-lg-40 mb-50">
                            <a href="">
                                <div class="media overflow-hidden">
                                    <img src="https://t3.ftcdn.net/jpg/01/80/80/28/360_F_180802852_C3Zm4g9avBz5osPEA769dF0KKp5cQZYT.jpg" class="img-fluid" alt="">
                                </div>
                            </a>
                            <div class="date">
                                <span>15</span>
                                <span>Sep</span>
                                <span>2025</span>
                            </div>
                        </div>
                        <div class="content pr-sm-25 pl-sm-25 pr-30 pb-30 pl-30">
                            <div class="post-author mb-5">
                                <a href="javascript:void(0);">Customer Stories</a>
                            </div>
                            <h4><a href="">Inspiring Journeys with Apex Jet</a></h4>
                            <div class="btn-link-share mt-15">
                                <a href="" class="theme-btn btn-border">Read More <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

        
    </div>
    <!-- get-free end -->
    
    <!-- get-free end -->

    <!-- our-team-home-1 start -->
    
    <!-- our-team-home-1 end -->

    

         <!-- planning-success start -->
    <section
    class="planning-success pb-xs-80 pt-xs-80 pt-sm-100 pb-sm-100 pt-md-100 pb-md-100 pt-120 pb-130 overflow-hidden"
    style="background-image: url('https://youroutright.com/public/assets/img/home/planning-success-bg.png');">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-sm-12">
                <div class="planning-success__content mb-xs-35">
                    <h2 class="title mb-20 mb-sm-15 mb-xs-10 color-white">Your Journey Starts with Apex Jet Global</h2>

                    <div class="description font-la color-white mb-40 mb-sm-30 mb-xs-20">
                        <p>At Apex Jet Global, we make booking your flights an unforgettable experience. Whether you're flying for business or leisure, we offer the best options to get you to your destination smoothly. Our platform serves up the best deals, ensures customer satisfaction, and guarantees a seamless journey, from booking your flight to landing at your final destination. Trust us for hassle-free and comfortable travel that suits your lifestyle and needs. Let us take you places—wherever you need to go, we’ve got you covered.</p>
                    </div>

                    <a href="" class="theme-btn btn-sm btn-red">Book Your Flight Now <i
                            class="far fa-chevron-double-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- planning-success end -->

<!-- testimonial start -->
<section class="testimonial pb-xs-80 pt-xs-80 pt-sm-100 pb-sm-100 pt-md-100 pb-md-100 pt-50 pb-50 overflow-hidden">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-sm-9">
                <div class="employee-friendly__content">
                    <span class="sub-title fw-500 color-red text-uppercase mb-sm-10 mb-xs-5 mb-15 d-block">
                        <img src="https://media.licdn.com/dms/image/v2/D5612AQGdX79cZ6MHWg/article-cover_image-shrink_720_1280/article-cover_image-shrink_720_1280/0/1685032739763?e=2147483647&v=beta&t=LoOrYJ8MIBnoY1BY15EzTET3fsooe9O5MTvcIPtb7Q0" class="img-fluid mr-10" alt="">
                        What Our Customers Say
                    </span>
                    <h2 class="title color-pd_black">Trusted by Travelers Worldwide</h2>
                </div>
            </div>

            <div class="col-sm-3">
                <div class="slider-controls slider-controls-two mt-xs-15">
                    <div class="testimonial-slider-arrows d-flex align-content-center justify-content-sm-end">
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Testimonial 1 -->
            <div class="col-12 col-md-3 mb-4">
                <div class="testimonial__item testimonial-item-three">
                    <div class="testimonial__item-header d-flex justify-content-between align-items-center mb-30 mb-sm-25 mb-xs-20">
                        <div class="left d-flex align-items-center">
                            <div class="media overflow-hidden">
                                <img src="https://media.licdn.com/dms/image/v2/D4D12AQGKO3PM8sIF0Q/article-cover_image-shrink_720_1280/article-cover_image-shrink_720_1280/0/1663239322830?e=2147483647&v=beta&t=HWYJenUVJgDbSDSNJh75QPNGaZkWAe8eSPLjpxHWb4c" class="img-fluid" alt="">
                            </div>
                            <div class="meta">
                                <div class="starts">
                                    <ul>⭐⭐⭐⭐⭐</ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="description font-la mb-25">
                        <p>Apex Jet Global made booking my flight to Europe effortless. Their service is top-notch, and I had a smooth journey. Highly recommend!</p>
                    </div>
                    <div class="testimonial__item-footer d-flex justify-content-between">
                        <div class="socail-link">
                            <span class="name">Chinwe Okafor <span>- Nigeria</span></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="col-12 col-md-3 mb-4">
                <div class="testimonial__item testimonial-item-three">
                    <div class="testimonial__item-header d-flex justify-content-between align-items-center mb-30 mb-sm-25 mb-xs-20">
                        <div class="left d-flex align-items-center">
                            <div class="media overflow-hidden">
                                <img src="https://static.wixstatic.com/media/9c9b87_fa94cbf37a5943cc85e5c8a2993e9a58~mv2.jpg/v1/fill/w_640,h_626,al_c,q_85,usm_0.66_1.00_0.01,enc_avif,quality_auto/9c9b87_fa94cbf37a5943cc85e5c8a2993e9a58~mv2.jpg" class="img-fluid" alt="">
                            </div>
                            <div class="meta">
                                <div class="starts">
                                    <ul>⭐⭐⭐⭐⭐</ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="description font-la mb-25">
                        <p>I had the most comfortable and enjoyable flight thanks to Apex Jet Global. Booking was easy, and their customer support was amazing!</p>
                    </div>
                    <div class="testimonial__item-footer d-flex justify-content-between">
                        <div class="socail-link">
                            <span class="name">Daniel Osei <span>- Ghana</span></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Testimonial 3 -->
            <div class="col-12 col-md-3 mb-4">
                <div class="testimonial__item testimonial-item-three">
                    <div class="testimonial__item-header d-flex justify-content-between align-items-center mb-30 mb-sm-25 mb-xs-20">
                        <div class="left d-flex align-items-center">
                            <div class="media overflow-hidden">
                                <img src="https://www.terry.uga.edu/wp-content/uploads/Digital-Sales-Marketing-Basics_crop.jpg" class="img-fluid" alt="">
                            </div>
                            <div class="meta">
                                <div class="starts">
                                    <ul>⭐⭐⭐⭐⭐</ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="description font-la mb-25">
                        <p>The booking process was fast and easy with Apex Jet Global. I got the best deals for my flights to the US. I’ll definitely book again!</p>
                    </div>
                    <div class="testimonial__item-footer d-flex justify-content-between">
                        <div class="socail-link">
                            <span class="name">Amina Yusuf <span>- Kenya</span></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Testimonial 4 -->
            <div class="col-12 col-md-3 mb-4">
                <div class="testimonial__item testimonial-item-three">
                    <div class="testimonial__item-header d-flex justify-content-between align-items-center mb-30 mb-sm-25 mb-xs-20">
                        <div class="left d-flex align-items-center">
                            <div class="media overflow-hidden">
                                <img src="https://lsuonline-static.s3.amazonaws.com/media/images/2020/11/11/prog-digital-marketing.jpg" class="img-fluid" alt="">
                            </div>
                            <div class="meta">
                                <div class="starts">
                                    <ul>⭐⭐⭐⭐⭐</ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="description font-la mb-25">
                        <p>Booked my flight with Apex Jet Global, and I couldn’t be happier. The entire process was seamless, and I felt completely taken care of.</p>
                    </div>
                    <div class="testimonial__item-footer d-flex justify-content-between">
                        <div class="socail-link">
                            <span class="name">Sarah Muchiri <span>- Uganda</span></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Testimonial 5 -->
            <div class="col-12 col-md-3 mb-4">
                <div class="testimonial__item testimonial-item-three">
                    <div class="testimonial__item-header d-flex justify-content-between align-items-center mb-30 mb-sm-25 mb-xs-20">
                        <div class="left d-flex align-items-center">
                            <div class="media overflow-hidden">
                                <img src="https://www.fca.edu.sg/wp-content/uploads/2023/03/how-to-make-digital-marketing-your-side-hustle.jpg" class="img-fluid" alt="">
                            </div>
                            <div class="meta">
                                <div class="starts">
                                    <ul>⭐⭐⭐⭐⭐</ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="description font-la mb-25">
                        <p>Efficient, reliable, and professional – Apex Jet Global is my go-to travel agency for booking flights. Highly recommended!</p>
                    </div>
                    <div class="testimonial__item-footer d-flex justify-content-between">
                        <div class="socail-link">
                            <span class="name">Jackie Thompson <span>- South Africa</span></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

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
    