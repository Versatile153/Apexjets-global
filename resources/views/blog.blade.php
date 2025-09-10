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
                        <div class="transparent-text">News & Blog</div>
                        <div class="page-title">
                            <h1>Our <span>Blogs</span></h1>
                        </div>
                    </div>

                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Our Blogs</li>
                        </ol>
                    </nav>
                </div>

                <div class="col-md-6">
                    <div class="page-banner__media mt-xs-30 mt-sm-40">
                        <img src="https://www.apexhotels.co.uk/media/plhjpjql/atcl-rm-tdb-bedroom2-dsc08362.jpg?anchor=center&mode=crop&width=1000&height=500&rnd=132653673916870000" class="img-fluid" alt="Apex Global Flights">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- page-banner end -->

    <!-- blog-area start -->
    <section class="blog pb-xs-80 pt-xs-80 pt-sm-100 pb-sm-100 pt-md-100 pb-md-100 pt-120 pb-120 overflow-hidden">
        <div class="container">
            <div class="row">
                <div class="col-xl-8">
                    <div class="blog-item blog-standard mb-xs-30 mb-sm-35 mb-md-40 mb-50">
                        <div class="blog-featured-thumb mb-xs-30 mb-sm-30 mb-md-35 mb-lg-40 mb-40">
                            <div class="media overflow-hidden">
                                <img src="https://www.apexhotels.co.uk/media/esqdbgxi/atcl-rm-gdb-living-area-dsc07475.jpg?anchor=center&mode=crop&width=1000&height=500&rnd=132410102249870000" class="img-fluid" alt="Flight Booking Policy">
                            </div>
                        </div>
                        <div class="content pr-sm-25 pr-xs-15 pl-xs-15 pl-sm-25 pr-xs-15 pr-30 pl-30 pb-xs-25 pb-sm-30 pb-40">
                            <div class="post-meta mb-10">
                                <a href="javascript:void(0);"><i class="fa fa-folder-open"></i>About Apex Global</a>
                                <a href="javascript:void(0);"><i class="fa fa-clock"></i>10 Dec, 2024</a>
                                <a href="javascript:void(0);"><i class="fa fa-eye"></i>150 Views</a>
                            </div>
                            <h3><a href="#">Flight Booking Policies at Apex Global</a></h3>
                            <p>
                                At Apex Global, we ensure a hassle-free flight booking experience with clear policies on cancellations, refunds, and booking modifications. Our priority is customer satisfaction.
                            </p>
                            <div class="btn-link-share mt-xs-10 mt-sm-10 mt-md-15 mt-25">
                                <a href="#" class="theme-btn btn-border btn-fill">Read More <i class="fas fa-long-arrow-alt-right"></i></a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="blog-item blog-standard mb-xs-30 mb-sm-35 mb-md-40 mb-50">
                        <div class="blog-featured-thumb mb-xs-30 mb-sm-30 mb-md-35 mb-lg-40 mb-40">
                            <div class="media overflow-hidden">
                                <img src="https://sp-ao.shortpixel.ai/client/q_glossy,ret_img,w_700/https://apexjet.aero/wp-content/uploads/2019/11/apex-jet-center-cabin-louisiana-700x441.jpeg" class="img-fluid" alt="Smart Travel Tips">
                            </div>
                        </div>
                        <div class="content pr-sm-25 pr-xs-15 pl-xs-15 pl-sm-25 pr-xs-15 pr-30 pl-30 pb-xs-25 pb-sm-30 pb-40">
                            <div class="post-meta mb-10">
                                <a href="javascript:void(0);"><i class="fa fa-folder-open"></i>Travel Tips</a>
                                <a href="javascript:void(0);"><i class="fa fa-clock"></i>01 Dec, 2024</a>
                                <a href="javascript:void(0);"><i class="fa fa-eye"></i>200 Views</a>
                            </div>
                            <h3><a href="#">Smart Tips for Stress-Free Travel</a></h3>
                            <p>
                                Traveling can be stressful, but with Apex Global's smart travel tips, you can ensure a smooth journey. Learn how to prepare for your flight and avoid common mistakes.
                            </p>
                            <div class="btn-link-share mt-xs-10 mt-sm-10 mt-md-15 mt-25">
                                <a href="#" class="theme-btn btn-border btn-fill">Read More <i class="fas fa-long-arrow-alt-right"></i></a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="blog-item blog-standard mb-xs-30 mb-sm-35 mb-md-40 mb-50">
                        <div class="blog-featured-thumb mb-xs-30 mb-sm-30 mb-md-35 mb-lg-40 mb-40">
                            <div class="media overflow-hidden">
                                <img src="https://www.lonemountainaircraft.com/wp-content/uploads/2023/12/CirrusJet-N707SN-023.jpg" class="img-fluid" alt="Apex Global Flight Deals">
                            </div>
                        </div>
                        <div class="content pr-sm-25 pr-xs-15 pl-xs-15 pl-sm-25 pr-xs-15 pr-30 pl-30 pb-xs-25 pb-sm-30 pb-40">
                            <div class="post-meta mb-10">
                                <a href="javascript:void(0);"><i class="fa fa-folder-open"></i>Special Offers</a>
                                <a href="javascript:void(0);"><i class="fa fa-clock"></i>20 Nov, 2024</a>
                                <a href="javascript:void(0);"><i class="fa fa-eye"></i>345 Views</a>
                            </div>
                            <h3><a href="#">Exclusive Flight Deals with Apex Global</a></h3>
                            <p>
                                Explore exclusive flight deals and discounts with Apex Global. Book your next vacation or business trip at unbeatable prices. Don't miss out on these limited-time offers.
                            </p>
                            <div class="btn-link-share mt-xs-10 mt-sm-10 mt-md-15 mt-25">
                                <a href="#" class="theme-btn btn-border btn-fill">Read More <i class="fas fa-long-arrow-alt-right"></i></a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="blog-item blog-standard mb-xs-30 mb-sm-35 mb-md-40 mb-50">
                        <div class="blog-featured-thumb mb-xs-30 mb-sm-30 mb-md-35 mb-lg-40 mb-40">
                            <div class="media overflow-hidden">
                                <img src="https://apexaviationadvisors.com/wp-content/uploads/2024/10/Charter_Membership_Program_Img.jpg" class="img-fluid" alt="Flight Booking Guide">
                            </div>
                        </div>
                        <div class="content pr-sm-25 pr-xs-15 pl-xs-15 pl-sm-25 pr-xs-15 pr-30 pl-30 pb-xs-25 pb-sm-30 pb-40">
                            <div class="post-meta mb-10">
                                <a href="javascript:void(0);"><i class="fa fa-folder-open"></i>Booking Tips</a>
                                <a href="javascript:void(0);"><i class="fa fa-clock"></i>15 Nov, 2024</a>
                                <a href="javascript:void(0);"><i class="fa fa-eye"></i>50 Views</a>
                            </div>
                            <h3><a href="#">The Ultimate Guide to Booking Flights</a></h3>
                            <p>
                                New to booking flights? Read Apex Global's ultimate guide to navigating the flight booking process, from selecting the right flight to making the best purchase decisions.
                            </p>
                            <div class="btn-link-share mt-xs-10 mt-sm-10 mt-md-15 mt-25">
                                <a href="#" class="theme-btn btn-border btn-fill">Read More <i class="fas fa-long-arrow-alt-right"></i></a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="blog-item blog-standard mb-xs-30 mb-sm-35 mb-md-40 mb-50">
                        <div class="blog-featured-thumb mb-xs-30 mb-sm-30 mb-md-35 mb-lg-40 mb-40">
                            <div class="media overflow-hidden">
                                <img src="https://www.mercuryjets.com/wp-content/uploads/2020/01/Elk-River-MN-Private-Jet-Charter.jpg" class="img-fluid" alt="Flight Booking Security">
                            </div>
                        </div>
                        <div class="content pr-sm-25 pr-xs-15 pl-xs-15 pl-sm-25 pr-xs-15 pr-30 pl-30 pb-xs-25 pb-sm-30 pb-40">
                            <div class="post-meta mb-10">
                                <a href="javascript:void(0);"><i class="fa fa-folder-open"></i>Security & Privacy</a>
                                <a href="javascript:void(0);"><i class="fa fa-clock"></i>01 Oct, 2024</a>
                                <a href="javascript:void(0);"><i class="fa fa-eye"></i>110 Views</a>
                            </div>
                            <h3><a href="#">Ensuring Security in Flight Bookings</a></h3>
                            <p>
                                At Apex Global, your privacy and security are our top priorities. Learn more about our secure booking process and how we protect your sensitive information.
                            </p>
                            <div class="btn-link-share mt-xs-10 mt-sm-10 mt-md-15 mt-25">
                                <a href="#" class="theme-btn btn-border btn-fill">Read More <i class="fas fa-long-arrow-alt-right"></i></a>
                            </div>
                        </div>
                    </div>
                    
                </div>
                
                <div class="col-xl-4">
                    <div class="widget-area">
                        <div class="widget search-widget mb-xs-30 mb-sm-35 mb-md-40">
                            <div class="search-box">
                                <input type="text" class="form-control" placeholder="Search here...">
                                <button type="submit"><i class="fa fa-search"></i></button>
                            </div>
                        </div>
                        
                        <div class="widget categories-widget mb-xs-30 mb-sm-35 mb-md-40">
                            <h4 class="widget-title">Categories</h4>
                            <ul>
                                <li><a href="#">About Apex Global</a></li>
                                <li><a href="#">Flight Booking Tips</a></li>
                                <li><a href="#">Special Offers & Deals</a></li>
                                <li><a href="#">Travel Security</a></li>
                                <li><a href="#">Client Testimonials</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- blog-area end -->

@endsection
