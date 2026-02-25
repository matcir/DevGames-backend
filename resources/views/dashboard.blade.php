@extends('layouts.app')

@section('content')
<div class="min-vh-100 d-flex flex-column justify-content-center align-items-center bg-light">
    <h1 class="mb-4 text-center">
        Benvenuto, {{ Auth::user()->name }}!
    </h1>

    <p class="mb-4 text-center text-secondary fs-5">
        Vai alla pagina di gestione ↓
    </p>

    <a href="{{ url('/games') }}" class="btn btn-primary btn-lg">
        Vai a Giochi
    </a>
</div>
@endsection