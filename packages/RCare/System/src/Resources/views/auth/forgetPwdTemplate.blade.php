<!-- resources/views/MailPHP.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $mailData['title'] }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #333; line-height: 1.6; }
        .container { padding: 20px; background-color: #f9f9f9; border: 1px solid #ddd; }
        .button { display: inline-block; padding: 10px 20px; margin-top: 10px; color: #fff; background-color: #007bff; text-decoration: none; border-radius: 5px; }
        .footer { margin-top: 20px; font-size: 12px; color: #888; }
    </style>
</head>
<body>
    <div class="container">
        <h2>{{ $mailData['title'] }}</h2>
        <p>{{ $mailData['message'] }}</p>
        <p><a href="{{ $mailData['button_url'] }}" class="button">{{ $mailData['button_text'] }}</a></p>
    </div>
    <div class="footer">
        <p>{{ $mailData['button_text'] }}</p>
    </div>
</body>
</html>
