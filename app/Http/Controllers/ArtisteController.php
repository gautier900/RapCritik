<?php

namespace App\Http\Controllers;

use App\Models\Artiste;
use Illuminate\Support\Facades\Gate;

class ArtisteController extends Controller
{
    public function show(Artiste $artiste)
    {
        return view('artistes.show', ['artiste' => $artiste]);
    }

    // --- Réservé aux administrateurs ---

    public function create()
    {
        Gate::authorize('est-admin');

        return view('artistes.create');
    }

    public function store()
    {
        Gate::authorize('est-admin');

        $artiste = Artiste::create($this->valider());

        return redirect('/artistes/'.$artiste->id)->with('succes', 'Artiste ajouté.');
    }

    public function edit(Artiste $artiste)
    {
        Gate::authorize('est-admin');

        return view('artistes.edit', ['artiste' => $artiste]);
    }

    public function update(Artiste $artiste)
    {
        Gate::authorize('est-admin');

        $artiste->update($this->valider());

        return redirect('/artistes/'.$artiste->id)->with('succes', 'Artiste modifié.');
    }

    public function destroy(Artiste $artiste)
    {
        Gate::authorize('est-admin');

        $artiste->delete();

        return redirect('/admin')->with('succes', 'Artiste supprimé.');
    }

    // Mêmes règles pour l'ajout et la modification
    private function valider()
    {
        return request()->validate([
            'nom' => 'required|string|max:255',
            'ville' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:5000',
            'photo_url' => 'nullable|url|max:255',
        ]);
    }
}
