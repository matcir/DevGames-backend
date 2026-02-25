@extends("layouts.games")

@section("title", "I tuoi giochi")

@section("content")

<div class="container my-5">

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Chiudi"></button>
    </div>
    @endif

    <div class="d-flex justify-content-start mb-4">
        <a href="{{ route('games.create') }}" class="btn btn-success">
            Inserisci un nuovo gioco
        </a>
    </div>

    <div class="row g-4">
        @foreach($games as $game)
        <div class="col-md-3 d-flex">
            <div class="card h-100 w-100">
                <img src="{{ asset('storage/' . $game->cover_image) }}"
                    class="card-img-top"
                    alt="{{ $game->name }}"
                    style="object-fit: cover; height: 200px;">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $game->name }}</h5>
                    <span class="card-text">{{ $game->developer }}</span>
                    <span class="card-text">{{ $game->release_year }}</span>

                    <div class="mt-auto">
                        <a href="{{ route('games.show', $game) }}" class="btn btn-primary w-100 mt-3">
                            Dettagli
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

</div>

@endsection