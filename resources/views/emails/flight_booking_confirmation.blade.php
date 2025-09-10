<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flight Booking Quote Confirmation</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            font-size: 28px;
            color: #007BFF;
            text-align: center;
            margin-bottom: 20px;
        }
        h2 {
            font-size: 24px;
            color: #333;
            margin-top: 20px;
            text-align: center;
        }
        p {
            font-size: 16px;
            color: #555;
            line-height: 1.6;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #f9f9f9;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #007BFF;
            color: #fff;
        }
        td {
            color: #555;
        }
        .cta {
            text-align: center;
            margin-top: 30px;
        }
        .button {
            background-color: #007BFF;
            color: #fff;
            padding: 14px 24px;
            border-radius: 5px;
            font-weight: bold;
            text-decoration: none;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 14px;
            color: #888;
        }
        .footer a {
            color: #007BFF;
            text-decoration: none;
        }

        /* Responsive Design */
        @media (max-width: 600px) {
            .container {
                padding: 15px;
            }
            th, td {
                padding: 10px;
            }
            .button {
                padding: 12px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Flight Booking Quote Confirmation</h1>
        <p>Dear {{ $flightDetails['name'] }},</p>

        <p>Thank you for choosing Apex Jets! Your flight quote request has been successfully received. Our team will be reaching out to you shortly via email or phone with the final details.</p>

        <h2>Your Flight Quote</h2>

        <table>
            <tr>
                <th>Flight Carrier</th>
                <td>{{ $flightDetails['flight_carrier'] }}</td>
            </tr>
            <tr>
                <th>From</th>
                <td>{{ $flightDetails['departure_code'] }}</td>
            </tr>
            <tr>
                <th>To</th>
                <td>{{ $flightDetails['arrival_code'] }}</td>
            </tr>
            
            <tr>
                <th>Departure Time</th>
                <td>{{ $flightDetails['departure_time'] ?? 'Not Provided' }}</td>
            </tr>
        </table>

        <div class="cta">
            <p>If you have any questions or need further assistance, our team is here to help. We’ll be in touch soon!</p>
            <a href="mailto:supports@apexjets.org" class="button">Contact Us</a>
        </div>

        <div class="footer">
            <p>&copy; 2025 Apex Jets. All Rights Reserved.</p>
            <p>If you have any questions, feel free to <a href="mailto:supports@apexjets.org">contact us</a>.</p>
        </div>
    </div>
</body>
</html>
