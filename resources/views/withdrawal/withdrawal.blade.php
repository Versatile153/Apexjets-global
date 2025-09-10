@extends('layouts.app2')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container mt-5">
    <h3 class="text-center mb-4">Request a Withdrawal</h3>
    
    @if(session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: "{{ session('error') }}",
                customClass: {
                    popup: 'swal-popup'
                }
            });
        </script>
    @endif
    
    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: "{{ session('success') }}",
                customClass: {
                    popup: 'swal-popup'
                }
            });
        </script>
    @endif

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0 rounded">
                <div class="card-body p-4">
                    <form id="withdraw-form" action="{{ route('withdraw.submit') }}" method="POST">
                        @csrf

                        <div class="form-group mb-3">
                            <input type="number" name="amount" id="amount" class="form-control form-control-lg" placeholder="Amount to Withdraw" required style="font-size: 15px;">
                        </div>

                        <div class="form-group mb-3">
                            <input type="text" name="account_number" id="account_number" class="form-control form-control-lg" placeholder="Account Number" required style="font-size: 15px;">
                        </div>

                        <div class="form-group mb-3">
                            <input type="text" name="bank_name" id="bank_name" class="form-control form-control-lg" placeholder="Bank Name" required style="font-size: 15px;">
                        </div>

                        <div class="form-group mb-4">
                            <input type="text" name="account_name" id="account_name" class="form-control form-control-lg" placeholder="Account Name" required style="font-size: 15px;">
                        </div>

                        <button type="button" class="btn btn-block btn-lg" style="background:#F26A00;" onclick="confirmWithdrawal()">Submit Withdrawal</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Withdrawal Guidelines Section -->
    <div class="row mt-5">
        <div class="col-md-8 offset-md-2">
            <div class="card shadow-lg border-0 rounded">
                <div class="card-body p-4">
                    <h5 class="mb-3">Withdrawal Guidelines</h5>
                    <ul class="list-group">
                        <li class="list-group-item">You must maintain at least ₦500 after the withdrawal.</li>
                        <li class="list-group-item">Withdrawals are processed during business hours (9 AM to 5 PM).</li>
                        <li class="list-group-item">Please ensure all bank account details are correct before submitting a request.</li>
                        <li class="list-group-item">Once submitted, your request will be reviewed and processed.</li>
                        <li class="list-group-item">Withdrawal requests cannot be canceled after submission.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
    function confirmWithdrawal() {
        // Get values from the form
        var amount = document.getElementById('amount').value;
        var accountNumber = document.getElementById('account_number').value;
        var bankName = document.getElementById('bank_name').value;
        var accountName = document.getElementById('account_name').value;

        // Display SweetAlert confirmation with custom design and font size
        Swal.fire({
            title: 'Confirm Withdrawal',
            html: `
                <div class="card" style="font-size: 12px; padding: 10px;">
                    <div class="card-body">
                        <strong>Amount to Withdraw:</strong> ₦${amount}<br>
                        <strong>Account Number:</strong> ${accountNumber}<br>
                        <strong>Bank Name:</strong> ${bankName}<br>
                        <strong>Account Name:</strong> ${accountName}<br>
                        <br>
                        Are you sure you want to submit this withdrawal request?
                    </div>
                </div>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Submit',
            cancelButtonText: 'No, Cancel',
            customClass: {
                popup: 'swal-popup',
                title: 'swal-title',
                content: 'swal-content',
                confirmButton: 'swal-confirm-btn',
                cancelButton: 'swal-cancel-btn'
            },
            didOpen: () => {
                // Set font size to 15px for all elements in the SweetAlert
                document.querySelector('.swal-title').style.fontSize = '15px';
                document.querySelector('.swal-content').style.fontSize = '15px';
                document.querySelector('.swal-confirm-btn').style.fontSize = '15px';
                document.querySelector('.swal-cancel-btn').style.fontSize = '15px';
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Submit the form if the user confirms
                document.getElementById('withdraw-form').submit();
            }
        });
    }
</script>

<style>
    /* Custom styles for SweetAlert */
    .swal-popup {
        font-size: 15px !important;
        max-width: 500px;
        border-radius: 10px;
        padding: 20px;
    }
    .swal-title {
        font-size: 15px !important;
    }
    .swal-content {
        font-size: 15px !important;
    }
    .swal-confirm-btn {
        font-size: 15px !important;
        background-color: #F26A00;
        border-color: #F26A00;
    }
    .swal-cancel-btn {
        font-size: 15px !important;
        background-color: #ccc;
        border-color: #ccc;
    }
</style>

@endsection
