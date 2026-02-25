@extends('layouts.games')

@section('content')

<div class="container my-5">
    <h2 class="mb-4">Aggiungi un nuovo gioco</h2>

    <form action="{{ route('games.store') }}" method="POST" enctype="multipart/form-data">
        @csrf


        <div class="mb-3">
            <label for="name" class="form-label">Nome del gioco</label>
            <input type="text" name="name" id="name" class="form-control" placeholder="Inserisci il nome del gioco" required>
        </div>


        <div class="mb-3">
            <label for="developer" class="form-label">Sviluppatore</label>
            <input type="text" name="developer" id="developer" class="form-control" placeholder="Inserisci lo sviluppatore" required>
        </div>


        <div class="mb-3">
            <label for="release_year" class="form-label">Anno di rilascio</label>
            <input type="number" name="release_year" id="release_year" class="form-control" min="1970" max="2026" placeholder="YYYY" required>
        </div>

        <label for="genres" class="form-label">Seleziona genere/i:</label>
        <div class="gap-2 d-flex mb-3 flex-wrap">
            @foreach($genres as $genre)
            <div class="genre me-2">
                <input type="checkbox" name="genres[]" value="{{$genre->id}}" id="genre-{{$genre->id}}">
                <label for="genre-{{$genre->id}}">{{$genre->name}}</label>
            </div>
            @endforeach
        </div>

        <label for="platforms" class="form-label">Seleziona piattaforma/e:</label>
        <div class="gap-2 d-flex mb-3 flex-wrap">
            @foreach($platforms as $platform)
            <div class="me-2">
                <input type="checkbox" name="platforms[]" value="{{ $platform->id }}" id="platform-{{ $platform->id }}">
                <label for="platform-{{ $platform->id }}">{{ $platform->name }}</label>
            </div>
            @endforeach
        </div>

        <div class="mb-3">
            <label for="cover_image" class="form-label">Copertina (file)</label>
            <input type="file" name="cover_image" id="cover_image" class="form-control" accept="image/*" required>
        </div>


        <button type="submit" class="btn btn-primary">Salva gioco</button>
    </form>
</div>

@endsection