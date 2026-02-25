<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Game Dashboard') }}</title>

    {{-- Bootstrap + assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-body-secondary">

    <div class="min-vh-100 d-flex justify-content-center align-items-center">

        <div class="card shadow-sm border-0" style="width: 420px">

            <div class="card-body p-4">

                <div class="text-center mb-4">
                    <div class="fs-1 mb-2">🎮</div>
                    <h3 class="fw-bold mb-1">Game Dashboard</h3>
                    <small class="text-muted">
                        Accesso amministratori
                    </small>
                </div>

                {{ $slot }}

            </div>
        </div>

    </div>

</body>

</html>