<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href ="{{ route('home') }}">Home</a>
    <a href ="{{ route('about') }}">About</a>
    <a href ="{{ route('contactUs') }}">Contact us</a>
    <a href ="{{ route('team') }}">Team</a>
      
    <hr>
    <h1>{{$title}}</h1>

    {{ $slot }}
    
</body>
</html>