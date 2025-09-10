<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin153 Dashboard - ApexJet Global</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f9;
            font-family: 'Arial', sans-serif;
            min-height: 100vh;
        }
        .navbar {
            background: #F26A00;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .navbar-brand, .nav-link {
            color: white !important;
            font-weight: 500;
        }
        .nav-link:hover {
            color: #e65c00 !important;
        }
        .container-fluid {
            padding: 20px 40px;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .card-header {
            background: #F26A00;
            color: white;
            border-radius: 15px 15px 0 0;
            font-size: 1.5rem;
            font-weight: bold;
            padding: 15px;
        }
        .table {
            background: white;
            border-radius: 0 0 15px 15px;
            margin-bottom: 0;
        }
        .table thead {
            background: #f8f9fa;
            color: #333;
        }
        .table th, .table td {
            vertical-align: middle;
            padding: 12px;
        }
        .table a {
            color: #F26A00;
            text-decoration: none;
        }
        .table a:hover {
            text-decoration: underline;
        }
        .whatsapp-btn {
            color: #25D366;
            font-size: 1.2rem;
            margin-left: 5px;
        }
        .call-btn {
            color: #007bff;
            font-size: 1.2rem;
        }
        @media (max-width: 768px) {
            .container-fluid {
                padding: 20px;
            }
            .table {
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">ApexJet Global - Admin153</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('logout') }}" 
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-5">
        <h1 class="text-center mb-4 text-dark">Admin153 Dashboard</h1>

        <!-- Hotel Bookings -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-hotel"></i> Hotel Bookings
            </div>
            <div class="card-body">
                @if ($hotelBookings->isEmpty())
                    <p class="text-muted text-center">No hotel bookings found.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Hotel</th>
                                    <th>Check-In</th>
                                    <th>Check-Out</th>
                                    <th>Guests</th>
                                    <th>Rooms</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($hotelBookings as $booking)
                                    <tr>
                                        <td>{{ $booking->id }}</td>
                                        <td>{{ $booking->customer_name }}</td>
                                        <td><a href="mailto:{{ $booking->customer_email }}">{{ $booking->customer_email }}</a></td>
                                        <td>
                                            <a href="tel:{{ $booking->phone }}" class="call-btn"><i class="fas fa-phone"></i></a>
                                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $booking->phone) }}" 
                                               class="whatsapp-btn" target="_blank"><i class="fab fa-whatsapp"></i></a>
                                            {{ $booking->phone }}
                                        </td>
                                        <td>{{ $booking->hotel_name }}</td>
                                        <td>{{ $booking->check_in }}</td>
                                        <td>{{ $booking->check_out }}</td>
                                        <td>{{ $booking->guests }}</td>
                                        <td>{{ $booking->rooms }}</td>
                                        <td>{{ $booking->total_price }} {{ $booking->currency }}</td>
                                        <td>{{ $booking->status }}</td>
                                        <td>{{ $booking->created_at->diffForHumans() }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <!-- Flight Bookings -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-plane"></i> Flight Bookings
            </div>
            <div class="card-body">
                @if ($flightBookings->isEmpty())
                    <p class="text-muted text-center">No flight bookings found.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Carrier</th>
                                    <th>Departure</th>
                                    <th>Arrival</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($flightBookings as $booking)
                                    <tr>
                                        <td>{{ $booking->id }}</td>
                                        <td>{{ $booking->name }}</td>
                                        <td><a href="mailto:{{ $booking->email }}">{{ $booking->email }}</a></td>
                                        <td>
                                            <a href="tel:{{ $booking->phone }}" class="call-btn"><i class="fas fa-phone"></i></a>
                                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $booking->phone) }}" 
                                               class="whatsapp-btn" target="_blank"><i class="fab fa-whatsapp"></i></a>
                                            {{ $booking->phone }}
                                        </td>
                                        <td>{{ $booking->flight_carrier }}</td>
                                        <td>{{ $booking->departure_code }}</td>
                                        <td>{{ $booking->arrival_code }}</td>
                                        <td>{{ $booking->price }}</td>
                                        <td>{{ $booking->status }}</td>
                                        <td>{{ $booking->created_at->diffForHumans() }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <!-- Flight Quotes -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-file-alt"></i> Flight Quotes
            </div>
            <div class="card-body">
                @if ($flightQuotes->isEmpty())
                    <p class="text-muted text-center">No flight quotes found.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Passport</th>
                                    <th>Travelers</th>
                                    <th>Carrier</th>
                                    <th>Departure</th>
                                    <th>Arrival</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($flightQuotes as $quote)
                                    <tr>
                                        <td>{{ $quote->id }}</td>
                                        <td>{{ $quote->full_name }}</td>
                                        <td><a href="mailto:{{ $quote->email }}">{{ $quote->email }}</a></td>
                                        <td>
                                            <a href="tel:{{ $quote->phone }}" class="call-btn"><i class="fas fa-phone"></i></a>
                                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $quote->phone) }}" 
                                               class="whatsapp-btn" target="_blank"><i class="fab fa-whatsapp"></i></a>
                                            {{ $quote->phone }}
                                        </td>
                                        <td>{{ $quote->passport_number }}</td>
                                        <td>{{ $quote->num_travelers }}</td>
                                        <td>{{ $quote->carrier }}</td>
                                        <td>{{ $quote->departure }}</td>
                                        <td>{{ $quote->arrival }}</td>
                                        <td>{{ $quote->price }}</td>
                                        <td>{{ $quote->status }}</td>
                                        <td>{{ $quote->created_at->diffForHumans() }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>