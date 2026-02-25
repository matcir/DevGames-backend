@extends('layouts.games')

@section('title', 'Modifica il gioco')

@section('content')

<div class="container my-5">

    <form action="{{ route('games.update', $game) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Nome del gioco</label>
            <input type="text" name="name" id="name" value="{{$game->name}}" class="form-control" placeholder="Inserisci il nome del gioco" required>
        </div>


        <div class="mb-3">
            <label for="developer" class="form-label">Sviluppatore</label>
            <input type="text" name="developer" id="developer" value="{{$game->developer}}" class="form-control" placeholder="Inserisci lo sviluppatore" required>
        </div>


        <div class="mb-3">
            <label for="release_year" class="form-label">Anno di rilascio</label>
            <input type="number" name="release_year" id="release_year" value="{{$game->release_year }}" class="form-control" min="1970" max="2026" placeholder="YYYY" required>
        </div>

        <div class="form-control d-flex mb-3 flex-wrap">
            @foreach($genres as $genre)
            <div class="genre me-2">
                <input type="checkbox" name="genres[]" value="{{$genre->id}}" id="genre-{{$genre->id}}" {{$game->genres->contains($genre->id) ? 'checked' : '' }}>
                <label for="genre-{{$genre->id}}">{{$genre->name}}</label>
            </div>
            @endforeach
        </div>

        <div class="gap-2 d-flex mb-3 flex-wrap">
            @foreach($platforms as $platform)
            <div class="me-2">
                <input type="checkbox" name="platforms[]" value="{{ $platform->id }}" id="platform-{{ $platform->id }}" {{ $game->platforms->contains($platform->id) ? 'checked' : '' }}>
                <label for="platform-{{ $platform->id }}">{{ $platform->name }}</label>
            </div>
            @endforeach
        </div>


        <div class="mb-3">
            <p class="mb-2">Immagine attuale</p>
            <img src="{{ asset('storage/' . $game->cover_image) }}" alt="{{ $game->name }}" class="img-fluid mb-3" style="max-width: 200px;">
        </div>

        <div class="mb-3">
            <label for="cover_image" class="form-label">Sostituisci immagine (opzionale)</label>
            <input type="file" name="cover_image" id="cover_image" class="form-control" accept="image/*">
        </div>


        <button type="submit" class="btn btn-primary">Aggiorna gioco</button>
    </form>
</div>

@endsection