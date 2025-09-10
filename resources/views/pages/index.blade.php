@extends('layouts.app2')

@section('content')

<style>
    a {
        text-decoration: none !important;
    }

    body {
        background-color: #fff;
        font-size: 15px; /* Set the base font size */
    }

    /* Container for centering content */
    .form-container {
        display: flex;
        justify-content: center; /* Horizontally center */
        align-items: center; /* Vertically center */
        height: 100vh; /* Full viewport height */
    }

    /* Profile container to handle layout inside */
    .profile-container {
        max-width: 900px; /* Limit the width */
        width: 100%;
    }

    /* Styling for profile title */
    .form-title {
        text-align: center;
        font-size: 28px;
        font-weight: bold;
        margin-bottom: 20px;
    }

    .profile-card {
        margin-bottom: 20px;
    }

    .profile-details .list-group-item {
        border: none;
    }

    /* Styling for buttons */
    .btn-custom {
        width: 100%;
    }

    .profile-image {
        max-width: 120px;
        max-height: 120px;
    }

    .profile-image img {
        object-fit: cover;
        border-radius: 50%;
    }
</style>

<div class="form-container animate__animated animate__fadeIn">
    <div class="profile-container">
        <h2 class="form-title">User Profile</h2>

        <div class="row">
            <!-- Profile Image and Edit Section -->
            <div class="col-md-4 text-center mb-4">
                @php
                    $imagePath = $profile && $profile->image ? storage_path('app/public/' . $profile->image) : null;
                    $imageExists = $imagePath && file_exists($imagePath);
                @endphp

                <div class="profile-image mb-3">
                    <img src="{{ $imageExists ? asset('storage/' . $profile->image) : 'https://cdn-icons-png.flaticon.com/512/149/149071.png' }}" 
                         class="rounded-circle" alt="Profile Image">
                </div>

                <h3 class="font-weight-bold" style="font-size: 18px; color: #333;">{{ Auth::user()->name }}</h3>

                <div class="mt-3">
                    @if($profile)
                        <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-sm btn-custom">Edit Profile</a>
                    @else
                        <a href="{{ route('profile.create') }}" class="btn btn-success btn-sm btn-custom">Create Profile</a>
                    @endif
                </div>
            </div>

            <!-- Profile Details Section -->
            <div class="col-md-8">
                <div class="card shadow-lg border-0" style="text-align:center;font-size:15px;">
                    <div class="card-body">
                        <h5 class="card-title text-center mb-3" style="font-size: 22px; font-weight: bold; color: #007bff;">Profile Information</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item border-0"><strong>Email:</strong> {{ Auth::user()->email }}</li>
                            <li class="list-group-item border-0"><strong>Phone Number:</strong> {{ $profile->phone_number ?? 'N/A' }}</li>
                            <li class="list-group-item border-0"><strong>Bank Name:</strong> {{ $profile->bank_name ?? 'N/A' }}</li>
                            <li class="list-group-item border-0"><strong>Account Name:</strong> {{ $profile->account_name ?? 'N/A' }}</li>
                            <li class="list-group-item border-0"><strong>Account Number:</strong> {{ $profile->account_number ?? 'N/A' }}</li>
                            <li class="list-group-item border-0"><strong>Address:</strong> {{ $profile->address ?? 'N/A' }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        @if(session('success'))
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Profile Updated!',
                    text: '{{ session('success') }}',
                    showConfirmButton: true,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK',
                    background: '#f0f9ff',
                    customClass: {
                        popup: 'animate__animated animate__zoomIn'
                    }
                });
            </script>
        @endif

        @if(session('success'))
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Account Deleted',
                    text: '{{ session('success') }}',
                    showConfirmButton: false,
                    timer: 5000, // Keep the message visible for 5 seconds
                    background: '#f0f9ff',
                    customClass: {
                        popup: 'animate__animated animate__fadeOut'
                    }
                }).then(() => {
                    window.location.href = '/'; // Redirect to the home page
                });
            </script>
        @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 3000
        });
    </script>
@endif

@endsection
