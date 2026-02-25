<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'DevGames') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-light text-dark d-flex justify-content-center align-items-center" style="height:100vh;">

    <div class="text-center">
        <h1 class="display-4 mb-4">{{ config('app.name', 'DevGames') }}</h1>
        <p class="lead mb-4">Il tuo sito di giochi pronto per partire 🎮</p>

        @guest
        <div class="d-flex justify-content-center gap-3">
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Login</a>
            <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg">Register</a>
        </div>
        @else
        <a href="{{ url('/games') }}" class="btn btn-success btn-lg">Vai ai Giochi</a>
        @endguest
    </div>

</body>

</html>