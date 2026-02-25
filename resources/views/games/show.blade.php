@extends('layouts.games')

@section('title', $game->name)

@section('content')

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-sm">

                <img src="{{ asset('storage/' . $game->cover_image) }}"
                    class="card-img-top"
                    alt="{{ $game->name }}"
                    style="object-fit: cover; height: 350px;">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h3 class="card-title mb-0">{{ $game->name }}</h3>

                        <div class="d-flex gap-2">
                            <a class="btn btn-sm btn-outline-warning" href="{{ route('games.edit', $game) }}">
                                Modifica
                            </a>

                            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                Elimina
                            </button>
                        </div>
                    </div>

                    <p class="card-text mb-1"><strong>Sviluppatore:</strong> {{ $game->developer }}</p>
                    <p class="card-text mb-3"><strong>Anno di rilascio:</strong> {{ $game->release_year }}</p>

                    <hr>

                    <div class="mb-3">
                        <h6 class="mb-2">Generi:</h6>
                        @forelse($game->genres as $genre)
                        <span class="badge bg-primary me-1">{{ $genre->name }}</span>
                        @empty
                        <span class="text-muted">Nessuno</span>
                        @endforelse
                    </div>

                    <div class="mb-4">
                        <h6 class="mb-2">Piattaforme:</h6>
                        @forelse($game->platforms as $platform)
                        <span class="badge bg-secondary me-1">{{ $platform->name }}</span>
                        @empty
                        <span class="text-muted">Nessuna</span>
                        @endforelse
                    </div>

                </div>
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('games.index') }}" class="btn btn-primary">
                    ← Torna alla lista giochi
                </a>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="exampleModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Elimina Gioco</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
            </div>
            <div class="modal-body">
                Sei sicuro di voler eliminare questo gioco?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
                <form action="{{ route('games.destroy', $game) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Elimina</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection