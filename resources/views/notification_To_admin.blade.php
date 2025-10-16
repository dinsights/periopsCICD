<!-- <!DOCTYPE html>
<html>
<head>
    <title>New Patient Registration</title>
</head>
<body>
    <h2>New Patient Registered</h2>

    <p><strong>Provider Name:</strong> {{ $provider_name }}</p>
    <p><strong>Patient Name:</strong> {{ $patient_name }}</p>
    <p><strong>Email:</strong> {{ $email }}</p>
    <p><strong>Mobile Number:</strong> {{ $mobile }}</p>

     <p>
        This is to inform you that the above physician has added a new patient to the system.
    </p>
    <p>Please login to the admin panel to review this New Patient.</p>
</body>
</html> -->

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Patient Registration Notification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            line-height: 1.6;
        }
        .container {
            width: 90%;
            max-width: 600px;
            margin: auto;
            padding: 20px;
            border: 1px solid #ddd;
            background-color: #f9f9f9;
        }
        h2 {
            color: #2c3e50;
        }
        p {
            margin: 8px 0;
        }
        .footer {
            margin-top: 20px;
            font-size: 0.9em;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>New Patient Registration Alert</h2>

        <p>Dear Administrator,</p>

        <p>
            This is to inform you that a new patient has been registered in the system by the following provider:
        </p>

        <p><strong>Provider Name:</strong> {{ $provider_name }}</p>
        <p><strong>Patient Name:</strong> {{ $patient_name }}</p>
        <p><strong>Email Address:</strong> {{ $email }}</p>
        <p><strong>Mobile Number:</strong> {{ $mobile }}</p>

        <p>
            Kindly log in to the admin panel to review the patient details and take any necessary action.
        </p>

        <div class="footer">
            <p>Thank you,</p>
            <p>Healthcare Management System</p>
        </div>
    </div>
</body>
</html>
