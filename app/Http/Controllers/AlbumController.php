<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Artiste;
use App\Models\Favori;
use App\Models\Genre;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class AlbumController extends Controller
{
    public function index()
    {
        return view('albums.index', ['albums' => Album::all()]);
    }

    public function show(Album $album)
    {
        // Vaut null si l'album n'est pas en favori (ou si on n'est pas connecté)
        $favori = Favori::where('user_id', Auth::id())->where('album_id', $album->id)->first();

        return view('albums.show', ['album' => $album, 'favori' => $favori]);
    }

    // --- Réservé aux administrateurs ---

    public function create()
    {
        Gate::authorize('est-admin');

        return view('albums.create', ['artistes' => Artiste::all(), 'genres' => Genre::all()]);
    }

    public function store()
    {
        Gate::authorize('est-admin');

        $album = Album::create($this->valider());

        return redirect('/albums/'.$album->id)->with('succes', 'Album ajouté.');
    }

    public function edit(Album $album)
    {
        Gate::authorize('est-admin');

        return view('albums.edit', [
            'album' => $album,
            'artistes' => Artiste::all(),
            'genres' => Genre::all(),
        ]);
    }

    public function update(Album $album)
    {
        Gate::authorize('est-admin');

        $album->update($this->valider());

        return redirect('/albums/'.$album->id)->with('succes', 'Album modifié.');
    }

    public function destroy(Album $album)
    {
        Gate::authorize('est-admin');

        $album->delete();

        return redirect('/admin')->with('succes', 'Album supprimé.');
    }

    // Mêmes règles pour l'ajout et la modification
    private function valider()
    {
        return request()->validate([
            'titre' => 'required|string|max:255',
            'date_sortie' => 'required|date',
            'pochette_url' => 'nullable|url|max:255',
            'artiste_id' => 'required|exists:artistes,id',
            'genre_id' => 'required|exists:genres,id',
        ]);
    }
}
