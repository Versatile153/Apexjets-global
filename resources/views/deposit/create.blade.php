@extends('layouts.app2')

@section('content')
<style>
    a {
        text-decoration: none !important;
    }

    /* Reduce font size for input fields and placeholders */
    .form-control, .form-select {
        font-size: 15px !important;
    }

    .form-control::placeholder {
        font-size: 15px !important;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container py-5" style="margin-left:2rem;">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6"> <!-- Adjust width for responsiveness -->
            <div class="card shadow-lg">
                <div class="card-body">
                   <!-- Deposit Form Section -->
<div class="text-center mb-4">
    <h2>Deposit Form</h2>
    <p style="font-size: 14px;">
        Please provide the details below to make a deposit. Choose a payment method and enter the amount you wish to deposit.
    </p>

    <!-- Reveal Account Button -->
    <button class="btn " style="background:#000060;color:white;" data-bs-toggle="modal" data-bs-target="#accountModal">
        Reveal Account
    </button>
</div>

<!-- Bootstrap Modal -->
<div class="modal fade" id="accountModal" tabindex="-1" aria-labelledby="accountModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="accountModalLabel">Company Account Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <p><strong>Bank:</strong> XYZ Bank</p>
                <p>
                    <strong>Account Number:</strong> 
                    <span id="accountNumber">1234567890</span>
                    <button class="btn btn-sm btn-outline-secondary ms-2" onclick="copyAccountNumber()">
                        <i class="fas fa-copy"></i> <!-- Copy Icon -->
                    </button>
                </p>
                <p><strong>Account Name:</strong> Digital Online ProductCompany Ltd.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Include Bootstrap JS (If not already included in your project) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Include SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Copy to Clipboard Script with SweetAlert -->
<script>
    function copyAccountNumber() {
        let accountNumber = document.getElementById("accountNumber").innerText;
        navigator.clipboard.writeText(accountNumber).then(() => {
            Swal.fire({
                icon: 'success',
                title: 'Copied!',
                text: 'Account number has been copied to clipboard.',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2000
            });
        }).catch(err => {
            console.error("Failed to copy: ", err);
        });
    }
</script>

<!-- Include FontAwesome for Icons -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/js/all.min.js"></script>

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('deposit.store') }}" method="POST" id="depositForm">
                        @csrf
                        <div class="row">
                            <!-- Amount Field -->
                            <div class="col-md-6 mb-3">
                                <input type="number" class="form-control" id="amount" name="amount" placeholder="Enter deposit amount" required>
                                @error('amount')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Payment Method Field -->
                            <div class="col-md-6 mb-3">
                                <select class="form-select" id="payment_method" name="payment_method" required>
                                    <option value="bank">Bank</option>
                                    <option value="paypal">PayPal</option>
                                    <option value="stripe">Stripe</option>
                                </select>
                                @error('payment_method')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn  w-100" id="submitButton" style="background:#F26A00;">Submit Deposit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Capture the form submit event
    document.querySelector('#submitButton').addEventListener('click', function(e) {
        e.preventDefault(); // Prevent form submission

        // Get the form data
        let amount = document.querySelector('#amount').value;
        let paymentMethod = document.querySelector('#payment_method').value;

        // Show SweetAlert2 modal for confirmation
        Swal.fire({
            title: 'Confirm Your Deposit',
            html: ` 
                <strong>Amount:</strong> N${amount}<br>
                <strong>Payment Method:</strong> ${paymentMethod}<br>
                <br>
                <small>This is a final confirmation. Do you wish to proceed?</small>
            `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Proceed',
            cancelButtonText: 'No, Cancel',
            background: '#f8f9fa',
        }).then((result) => {
            if (result.isConfirmed) {
                // If confirmed, submit the form
                document.querySelector('#depositForm').submit();
            }
        });
    });
</script>

@endsection
