<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Genre;
use App\Models\Platform;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GameController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $games = Game::all();

        return view('games.index', compact("games"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $genres = Genre::all();

        $platforms = Platform::all();

        return view("games.create", compact('genres', 'platforms'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->all();

        $newGame = new Game();

        $newGame->name = $data['name'];
        $newGame->release_year = $data['release_year'];
        $newGame->developer = $data['developer'];
        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('covers', 'public');
            $newGame->cover_image = $path;
        }

        $newGame->save();

        $newGame->genres()->attach($data['genres'] ?? []);
        $newGame->platforms()->attach($data['platforms'] ?? []);

        return redirect()->route('games.show', $newGame);
    }

    /**
     * Display the specified resource.
     */
    public function show(Game $game)
    {
        return view("games.show", compact("game"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Game $game)
    {

        $genres = Genre::all();

        $platforms = Platform::all();

        return view('games.edit', compact('game', 'genres', 'platforms'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Game $game)
    {
        $data = $request->all();

        $game->name = $data['name'];
        $game->release_year = $data['release_year'];
        $game->developer = $data['developer'];

        if ($request->hasFile('cover_image')) {
            if ($game->cover_image && Storage::disk('public')->exists($game->cover_image)) {
                Storage::disk('public')->delete($game->cover_image);
            }

            $path = $request->file('cover_image')->store('covers', 'public');
            $game->cover_image = $path;
        }

        $game->update();

        $game->genres()->sync($data['genres'] ?? []);
        $game->platforms()->sync($data['platforms'] ?? []);

        return redirect()->route('games.show', $game);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Game $game)
    {

        $game->genres()->detach();
        $game->platforms()->detach();

        if ($game->cover_image && Storage::disk('public')->exists($game->cover_image)) {
            Storage::disk('public')->delete($game->cover_image);
        }

        $game->delete();
        return redirect()->route('games.index')->with('success', 'Gioco eliminato con successo!');
    }
}
