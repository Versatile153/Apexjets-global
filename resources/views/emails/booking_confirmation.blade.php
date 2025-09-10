<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flight Booking Confirmation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            background: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            margin: auto;
        }
        .header {
            background: #003366;
            color: #ffffff;
            padding: 20px;
            text-align: center;
            font-size: 22px;
            border-radius: 10px 10px 0 0;
        }
        .content {
            padding: 20px;
            color: #333333;
        }
        .table-container {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .table-container th, .table-container td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        .footer {
            text-align: center;
            font-size: 14px;
            color: #666666;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            Apex Jets - Flight Booking Confirmation
        </div>
        <div class="content">
            <p>Dear {{ $booking['name'] }},</p>
            <p>Thank you for submitting your flight request through our website. Apex Jets provides a top-tier air charter solution based on carefully selected aircraft operators monitored by our 24/7/365 operations team.</p>
            <p>Your dedicated account manager will be reaching out shortly through the provided phone number and email address. In the meantime, please review and verify the below details of your flight.</p>
            
            <h3>Flight Request #{{ $booking['id'] }}</h3>
            <table class="table-container">
                <tr>
                    <th>Your Contact Details</th>
                    <th>Our Contact Details</th>
                </tr>
                <tr>
                    <td>
                        {{ $booking['name'] }}<br>
                        {{ $booking['email'] }}<br>
                        Phone: {{ $booking['phone'] }}
                    </td>
                    <td>
                        Mercury Jets<br>
                        Phone: +1 7862650601 (TOLL-FREE)<br>
                        supports@apexjets.org
                    </td>
                </tr>
            </table>
            
            <h4>Request for Quote</h4>
            <p>
                <strong>From:</strong> {{ $booking['origin'] }}<br>
                <strong>To:</strong> {{ $booking['destination'] }}<br>
                <strong>Departure:</strong> {{ $booking['departure_date'] }}
            </p>
            <p>We look forward to speaking with you.</p>
        </div>
        <div class="footer">
            <p><strong>Apex Jets</strong><br>
               244 Fifth Avenue, Suite D-273 New York, NY 10001<br>
               Phone: +1 7862650601 (TOLL-FREE)</p>
        </div>
    </div>
</body>
</html>
