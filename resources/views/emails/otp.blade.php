<!DOCTYPE html>
<html>
<head>
    <title>Your OTP Code</title>
</head>
<body>
    <h2>Hello {{ $userName }},</h2>
    <p>Your OTP code is: <strong>{{ $otp }}</strong></p>
    <!-- <p>This code is valid for a limited time only.</p> -->
    <p>This code is valid for <strong>10 minutes</strong> only.</p>
    <p>If you did not request this, please ignore this email.</p>
    <p>Thank you,<br>Team PeriOp Ortho</p>
</body>
</html>
 