<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Physician Login Credentials</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            background-color: #f4f6f8;
        }
        .container {
            width: 90%;
            max-width: 600px;
            margin: 30px auto;
            padding: 20px;
            border: 1px solid #ddd;
            background-color: #ffffff;
        }
        h2 {
            color: #2c3e50;
            margin-bottom: 10px;
        }
        p {
            margin: 8px 0;
        }
        .credentials {
            background: #f9f9f9;
            padding: 15px;
            border: 1px dashed #aaa;
            margin: 20px 0;
        }
        .credentials p {
            margin: 6px 0;
        }
        .reset-link {
            margin-top: 15px;
            text-align: center;
        }
        .reset-link a {
            display: inline-block;
            padding: 10px 18px;
            background-color: #2c3e50;
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
        }
        .footer {
            margin-top: 25px;
            font-size: 0.9em;
            color: #666;
            text-align: center;
        }
        .footer img {
            max-width: 120px;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Physician Account Created</h2>

    <p>Dear {{ $physician_name }},</p>

    <p>
        Your physician account has been successfully created in the PeriOp system.
        Below are your login credentials:
    </p>

    <div class="credentials">
        <p><strong>Login Email:</strong> {{ $email }}</p>
        <p><strong>Login Password:</strong> {{ $password }}</p>
    </div>

    <p>
        You may continue using the above password, or update your password at any time
        using the link below:
    </p>

    <div class="reset-link">
        <a href="{{ $reset_url }}" target="_blank">
            Change / Reset Password
        </a>
    </div>

    <p style="margin-top: 15px;">
        For security reasons, we recommend changing your password after your first login.
    </p>

    <div class="footer">
        <p>Thank you,</p>

        <p>
            <img src="{{ asset('assets/images/logo.png') }}"
                 alt="PeriOp Logo">
        </p>
    </div>
</div>

</body>
</html>
