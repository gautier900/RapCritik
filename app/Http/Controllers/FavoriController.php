<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Favori;
use Illuminate\Support\Facades\Auth;

class FavoriController extends Controller
{
    public function index()
    {
        if (! Auth::check()) {
            return redirect('/login');
        }

        return view('favoris', ['albums' => Auth::user()->favoris]);
    }

    public function store(Album $album)
    {
        if (! Auth::check()) {
            return redirect('/login');
        }

        // On évite d'ajouter deux fois le même album
        $favori = Favori::where('user_id', Auth::id())->where('album_id', $album->id)->first();
        if ($favori === null) {
            Favori::create(['user_id' => Auth::id(), 'album_id' => $album->id]);
        }

        return redirect('/albums/'.$album->id)->with('succes', 'Album ajouté aux favoris.');
    }

    public function destroy(Album $album)
    {
        if (! Auth::check()) {
            return redirect('/login');
        }

        Favori::where('user_id', Auth::id())->where('album_id', $album->id)->delete();

        return redirect('/albums/'.$album->id)->with('succes', 'Album retiré des favoris.');
    }
}
