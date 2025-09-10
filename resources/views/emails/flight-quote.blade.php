<!DOCTYPE html>
<html>
<head>
    <title>Flight Quote - ApexJet Global</title>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f4f4f4;">
    <table width="100%" cellpadding="0" cellspacing="0" border="0">
        <tr>
            <td align="center">
                <table width="600px" cellpadding="20" cellspacing="0" border="0" style="background: #ffffff; border-radius: 10px; box-shadow: 0px 5px 20px rgba(0, 0, 0, 0.1);">
                    
                    <!-- Header Section -->
                    <tr>
                        <td align="center" style="background: #003366; color: #ffffff; padding: 15px; border-top-left-radius: 10px; border-top-right-radius: 10px;">
                            <h1 style="margin: 0; font-size: 24px;">ApexJet Global ✈️</h1>
                            <p style="margin: 5px 0; font-size: 14px;">Your Personalized Flight Quote</p>
                        </td>
                    </tr>

                    <!-- Greeting -->
                    <tr>
                        <td align="left" style="padding: 20px;">
                            <h2 style="color: #333;">Dear {{ $details['full_name'] }},</h2>
                            <p>We appreciate your interest in flying with <strong>ApexJet Global</strong>. Below are the details of your requested flight:</p>
                        </td>
                    </tr>

                    <!-- Flight Details Table -->
                    <tr>
                        <td align="center">
                            <table width="90%" cellpadding="10" cellspacing="0" border="0" style="border-collapse: collapse; background: #f9f9f9; border-radius: 10px;">
                                <tr style="background: #003366; color: #ffffff;">
                                    <th style="padding: 10px; text-align: left;">Flight</th>
                                    <td style="padding: 10px;">{{ $details['carrier'] }}</td>
                                </tr>
                                <tr>
                                    <th style="padding: 10px; text-align: left;">Departure</th>
                                    <td style="padding: 10px;">{{ $details['departure'] }}</td>
                                </tr>
                                <tr>
                                    <th style="padding: 10px; text-align: left;">Arrival</th>
                                    <td style="padding: 10px;">{{ $details['arrival'] }}</td>
                                </tr>
                               
                                <tr>
                                    <th style="padding: 10px; text-align: left;">Number of Travelers</th>
                                    <td style="padding: 10px;">{{ $details['num_travelers'] }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Call-to-Action -->
                    <tr>
                        <td align="center" style="padding: 20px;">
                            <p style="font-size: 16px;">To confirm your booking, click the button below:</p>
                          <a href="https://wa.me/17862650601?text=Hello%20ApexJet%20Global,%20I%20want%20to%20confirm%20my%20flight%20booking."
   style="background: #27ae60; color: #ffffff; padding: 12px 25px; text-decoration: none; font-size: 16px; font-weight: bold; border-radius: 5px;"
   target="_blank">
   Confirm Booking
</a>
>
                        </td>
                    </tr>

                    <!-- Contact Information -->
                    <tr>
                        <td align="center" style="padding: 20px; font-size: 14px; color: #555;">
                            <p>If you have any questions, feel free to contact us at:</p>
                            <p><strong>Email:</strong> supports@apexjets.org</p>
                            <p><strong>Phone:</strong> +17862650601</p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center" style="background: #003366; color: #ffffff; padding: 10px; border-bottom-left-radius: 10px; border-bottom-right-radius: 10px;">
                            <p style="margin: 0; font-size: 14px;">&copy; {{ date('Y') }} ApexJet Global. All Rights Reserved.</p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
