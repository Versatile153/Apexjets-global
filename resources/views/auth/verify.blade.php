@extends('layouts.app')

@section('content')
<!-- Bootstrap CDN link -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KyZXEJ6H7XI5gCjJXyWqlCqG5y5+LQjftbssxFUcbfmCdmUsapf7zZyFw6ROmZKm" crossorigin="anonymous">

<!-- Custom Style -->
<style>
    body {
    
    }

    .card {
        border-radius: 15px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        padding:13px;
    }

    .card-header {
        background-color: #007bff;
        border-radius: 15px 15px 0 0;
    }

    .card-body {
        background-color: #ffffff;
    }

    .btn-outline-primary {
        border-radius: 50px;
        padding: 12px 30px;
        font-size: 16px;
    }

    .footer {
        background-color: #f8f9fa;
    }

    .footer small {
        color: #6c757d;
    }

    .img-fluid {
        max-width: 120px;
        margin-bottom: 20px;
    }

    .lead {
        font-size: 1.2rem;
    }
</style>

<div class="container my-5 px-5 py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card border-0">
                <div class="card-header text-center text-white">
                    <h3 class="fw-bold mb-0">{{ __('Verify Your Email Address') }}</h3>
                </div>

                <div class="card-body text-center p-5">
                    <img src="https://247foods.ng/public/uploads/01651993668w-1920-h-800-247foods-web-banner-NEW1.jpg" 
                         alt="Instapadi Global Limited Logo" 
                         class="img-fluid mb-4">
                         
                    @if (session('resent'))
                        <div class="alert alert-success" role="alert">
                            {{ __('A fresh verification link has been sent to your email address.') }}
                        </div>
                    @endif

                    <p class="lead fw-medium mb-3">
                        {{ __('Welcome to Digital Online Product!') }}
                    </p>
                    <p class="text-muted mb-4">
                        {{ __('The process of buying and selling of goods and services online typically consists of the exchange of data and currency where our profits come from. We allow customers place an order via online stores, websites and social channels such as facebook pages, wassap groups.') }}
                    </p>

                    <p class="mb-4">
                        {{ __('Before proceeding, please check your email for a verification link to activate your account and join us in making a difference.') }}
                    </p>

                    <p>
                        {{ __('If you did not receive the email') }},
                        <form class="d-inline" method="POST" action="{{ route('verification.resend') }}">
                            @csrf
                            <button type="submit" class="btn btn-primary fw-bold">{{ __('Click Here to Request Another') }}</button>
                        </form>
                    </p>

                    <div class="mt-4">
                        <p class="text-muted small">
                            {{ __('At Instapadi, every step counts towards creating a more equitable and sustainable future.') }}
                        </p>
                    </div>
                </div>

                <div class="card-footer text-center footer rounded-bottom-4">
                    <small class="text-muted">
                        &copy; {{ date('Y') }} Digital Online Product Limited. {{ __('All rights reserved.') }}
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS and dependencies (Popper.js and Bootstrap JS) -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz4fnFO9gybB1G4J4W7a5i13I6HfX8zO3pYjmdgnfX5t9r0chP13M1b9qA6" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js" integrity="sha384-pzjw8f+ua7Kw1TIq0v8FqKkF7pm4W6gtnx8Fz+ZWY07zY6lPy6pIV6RI9M98uF0X" crossorigin="anonymous"></script>

@endsection
