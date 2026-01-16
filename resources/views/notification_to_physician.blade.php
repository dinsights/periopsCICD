<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Patient Assignment Notification</title>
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
        <h2>New Patient Assigned Alert</h2>

        <!-- <p>Dear {{ $provider_name }},</p> -->

         <p>
            Dear 
            @if(isset($email_type) && $email_type == 'admin')
                {{ $admin_name }},
            @else
                {{ $provider_name }},
            @endif
        </p>

        <p>
            A new patient has been assigned to you. Please review the patient details below:
        </p>

        <p><strong>Patient Name:</strong> {{ $patient_name }}</p>
        <p><strong>Email Address:</strong> {{ $email }}</p>
        <p><strong>Mobile Number:</strong> {{ $mobile }}</p>
        <p><strong>Assigned By Admin:</strong> {{ $admin_name }}</p>
        
        <p>
            Kindly log in to your physician panel to manage and review the patient. <strong>{{ $base_url }}</strong>
        </p>

        <div class="footer">
            <p>Thank you,</p>
            <p><img class="ps-3 img-fluid" src="<?php echo asset('assets/images/logo.png') ?>" alt="PeriOp Logo" style="max-width: 120px;"></p>
        </div>
    </div>
</body>
</html>
 