@extends("layouts.app")

@section("content")
    <!-- page-banner start -->
    <section class="page-banner pt-xs-60 pt-sm-80 overflow-hidden">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="page-banner__content mb-xs-10 mb-sm-15 mb-md-15 mb-20">
                        <div class="transparent-text">Inquiry</div>
                        <div class="page-title">
                            <h1>Customer <span>Details</span></h1>
                        </div>
                    </div>

                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Flights</li>
                        </ol>
                    </nav>
                </div>

                <div class="col-md-6">
                    <div class="card shadow-lg border-0 p-4 mt-xs-30 mt-sm-40 rounded text-center">
                        <h4 class="mb-3 text-success fw-bold">Inquiry Received</h4>
                        <p class="text-muted">
                            Thank you for submitting your inquiry. Our team has received your details and will contact you shortly with further instructions.
                        </p>
                        
                        <div class="alert alert-info mt-3">
                            <h5 class="fw-bold">Need Payment Details?</h5>
                            <p>To proceed with payment, kindly contact our customer support team using the details below:</p>
                            
                            <ul class="list-unstyled">
                                <li><strong>Email:</strong> support@apexjets.org</li>
                                <li><strong>Phone:</strong> +17862650601</li>
                                <li><strong>WhatsApp:</strong> +17862650601</li>
                            </ul>

                            <a href="mailto:support@apexjet.org" class="btn btn-primary rounded-pill mt-2">Contact Support</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SweetAlert2 CSS & JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: '{{ session('success') }}',
                    confirmButtonColor: '#FF9C00'
                });
            @endif

            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: '{{ session('error') }}',
                    confirmButtonColor: '#FF9C00'
                });
            @endif
        });
    </script>
@endsection
