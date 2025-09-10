<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Your Hotel Booking Quote</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6;">
    <h2>Your Hotel Booking Quote</h2>
    <p>Dear {{ $booking->customer_name }},</p>
    <p>Thank you for choosing Apex Jets! Here’s your hotel booking quote:</p>

    <h3>Booking Details</h3>
    <ul>
        <li><strong>Hotel:</strong> {{ $booking->hotel_name }} ({{ $booking->hotel_id }})</li>
        <li><strong>Location:</strong> {{ $booking->location }}</li>
        <li><strong>Offer ID:</strong> {{ $booking->offer_id }}</li>
        <li><strong>Check-In:</strong> {{ $booking->check_in }}</li>
        <li><strong>Check-Out:</strong> {{ $booking->check_out }}</li>
        <li><strong>Guests:</strong> {{ $booking->guests }}</li>
        <li><strong>Rooms:</strong> {{ $booking->rooms }}</li>

        <li><strong>Contact:</strong> {{ $booking->phone }}</li>
        <li><strong>Status:</strong> {{ $booking->status }}</li>
    </ul>

    <p>Please reply to this email to confirm your booking or contact us at supports@apexjets.org.</p>

    <p>Best regards,<br>Apex Jets Team</p>
</body>
</html>