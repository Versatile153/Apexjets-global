

@extends('layouts.app2')

@section('content')
 

   

    <style>
        a {
            text-decoration: none !important;
        }

        body {
            background-color: #fff;
        }

       
    </style>


<div class="form-container animate__animated animate__fadeIn">
    <h2 class="form-title">User Profile</h2>
   
 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="container py-5 profile-container">
        <div class="text-center mb-4">
            <h2 class="animate__animated animate__fadeIn">My Profile</h2>
        </div>

        <div class="profile-grid animate__animated animate__fadeIn">
            <!-- Profile Card Section -->
            <div class="profile-card text-center">
                @php
                    $imagePath = $profile && $profile->image ? storage_path('app/public/' . $profile->image) : null;
                    $imageExists = $imagePath && file_exists($imagePath);
                @endphp

                <img src="{{ $imageExists ? asset('storage/' . $profile->image) : 'https://cdn-icons-png.flaticon.com/512/149/149071.png' }}" 
                     class="rounded-circle mb-3" alt="Profile Image" 
                     width="120" height="120" 
                     onerror="this.onerror=null;this.src='https://cdn-icons-png.flaticon.com/512/149/149071.png';">

                <h3 class="font-weight-bold" style="font-size: 18px; color: #333;">{{ Auth::user()->name }}</h3>

                <div class="mt-3">
                    @if($profile)
                        <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-sm">Edit Profile</a>
                    @else
                        <a href="{{ route('profile.create') }}" class="btn btn-success btn-sm">Create Profile</a>
                    @endif
                </div>
            </div>

            <!-- Profile Details Section -->
            <div class="profile-details">
                <div class="card shadow-lg border-0">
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

<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Check for success session message and show SweetAlert -->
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







