@extends('layouts.app2')

@section('content')

    <style>
        a {
            text-decoration: none !important;
        }

        body {
            background-color: #f4f4f4;
            font-size: 15px;
        }

        /* Container for form */
        .form-container {
            max-width: 900px;
            margin: 50px auto;
            padding: 30px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* Title Styling */
        .form-title {
            text-align: center;
            margin-bottom: 30px;
            font-size: 24px;
            font-weight: 700;
            color: #007bff;
        }

        /* Form input field styling */
        .form-control {
            border-radius: 5px;
            padding: 10px;
            box-shadow: none;
        }

        /* Custom Button */
        .btn-submit {
            background-color: #007bff;
            color: white;
            border-radius: 5px;
            padding: 10px 20px;
            width: 100%;
        }

        .btn-submit:hover {
            background-color: #0056b3;
        }

        /* Two-column layout for large screens */
        @media (min-width: 768px) {
            .form-row {
                display: flex;
                gap: 20px;
            }

            .form-group {
                flex: 1 1 calc(50% - 20px);
            }
        }

        /* Make form fields responsive on small screens */
        .form-group input, .form-group textarea {
            width: 100%;
        }

        /* Reduce font size of placeholder text */
        .form-control::placeholder {
            font-size: 15px;
        }
    </style>

<div class="form-container animate__animated animate__fadeIn">
    <h2 class="form-title">Create User Profile</h2>

    <form action="/profile" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Personal Information Section -->
        <div class="form-row">
            <div class="form-group">
                <input type="text" class="form-control @error('name') is-invalid @enderror" style="font-size:15px;" id="name" name="name" placeholder="Enter full name" value="{{ old('name', Auth::user()->name) }}">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" placeholder="Enter email" style="font-size:15px;" value="{{ old('email', Auth::user()->email) }}">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Contact and Image Section -->
        <div class="form-row">
            <div class="form-group">
                <input type="text" class="form-control @error('phone_number') is-invalid @enderror" style="font-size:15px;" id="phone_number" name="phone_number" placeholder="Enter phone number" value="{{ old('phone_number') }}">
                @error('phone_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image">
                @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Bank Details Section -->
        <div class="form-row">
            <div class="form-group">
                <input type="text" class="form-control @error('bank_name') is-invalid @enderror" id="bank_name" name="bank_name" placeholder="Enter bank name" style="font-size:15px;" value="{{ old('bank_name') }}">
                @error('bank_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <input type="text" class="form-control @error('account_number') is-invalid @enderror" id="account_number" style="font-size:15px;" name="account_number" placeholder="Enter account number" value="{{ old('account_number') }}">
                @error('account_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Account Name and Address Section -->
        <div class="form-row">
            <div class="form-group">
                <input type="text" class="form-control @error('account_name') is-invalid @enderror" id="account_name" name="account_name" placeholder="Enter account name" style="font-size:15px;" value="{{ old('account_name') }}">
                @error('account_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" style="font-size:15px;" rows="4" placeholder="Enter address">{{ old('address') }}</textarea>
                @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <button type="submit" class="btn btn-submit">Submit</button>
    </form>

</div>

<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Display SweetAlert for Success -->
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

<!-- Bootstrap JS and dependencies -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>

@endsection
