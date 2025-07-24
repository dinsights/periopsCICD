<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $mailData['title'] }}</title>
</head>
<body>
    <h4>{{ $mailData['title'] }}</h4>  
    <h5>{{ $mailData['body'] }}</h5> 
    <p>{{ $mailData['message'] }}</p>   
    <p><a href="{{ $mailData['link'] }}"></a></p>
    <p>{{ $mailData['message1'] ?? '' }}</p>
    <p>{{ $mailData['message2'] ?? '' }}</p>
    <p>Regards</p>
    <span> <b> <a href="{{ $mailData['button_url'] }}">{{ $mailData['button_text'] }} </a></b></span> 
</body>
</html>
