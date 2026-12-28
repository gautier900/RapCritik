<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Support\Facades\Gate;

// Tout le contrôleur est réservé aux administrateurs.
// La liste des genres est affichée sur la page /admin.
class GenreController extends Controller
{
    public function create()
    {
        Gate::authorize('est-admin');

        return view('genres.create');
    }

    public function store()
    {
        Gate::authorize('est-admin');

        $data = request()->validate(['nom' => 'required|string|max:255']);
        Genre::create($data);

        return redirect('/admin')->with('succes', 'Genre ajouté.');
    }

    public function edit(Genre $genre)
    {
        Gate::authorize('est-admin');

        return view('genres.edit', ['genre' => $genre]);
    }

    public function update(Genre $genre)
    {
        Gate::authorize('est-admin');

        $data = request()->validate(['nom' => 'required|string|max:255']);
        $genre->update($data);

        return redirect('/admin')->with('succes', 'Genre modifié.');
    }

    public function destroy(Genre $genre)
    {
        Gate::authorize('est-admin');

        $genre->delete();

        return redirect('/admin')->with('succes', 'Genre supprimé.');
    }
}
