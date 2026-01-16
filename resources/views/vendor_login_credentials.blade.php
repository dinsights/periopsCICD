<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Vendor Login Credentials</title>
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
        .credentials {
            background: #fff;
            padding: 12px;
            border: 1px dashed #aaa;
            margin: 15px 0;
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
    <h2>Vendor Account Created</h2>

    <p>Dear {{ $vendor_name }},</p>

    <p>
        Your vendor account has been successfully created.  
        Below are your login credentials:
    </p>

    <div class="credentials">
        <p><strong>Login URL:</strong> {{ $base_url }}</p>
        <p><strong>Email:</strong> {{ $email }}</p>
        <p><strong>Password:</strong> {{ $password }}</p>
    </div>

    <p>
        Please log in using the above credentials and change your password after first login.
    </p>

    <div class="footer">
        <p>Thank you,</p>
        <p>
            <img src="{{ asset('assets/images/logo.png') }}" 
                 alt="PeriOp Logo" 
                 style="max-width: 120px;">
        </p>
    </div>
</div>
</body>
</html>
  