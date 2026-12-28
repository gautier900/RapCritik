<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class ReviewController extends Controller
{
    public function create(Album $album)
    {
        if (! Auth::check()) {
            return redirect('/login');
        }

        return view('reviews.create', ['album' => $album]);
    }

    public function store(Album $album)
    {
        if (! Auth::check()) {
            return redirect('/login');
        }

        $data = $this->valider();

        $data['user_id'] = Auth::id();
        $data['album_id'] = $album->id;
        Review::create($data);

        return redirect('/albums/'.$album->id)->with('succes', 'Critique publiée.');
    }

    public function edit(Review $review)
    {
        Gate::authorize('modifier-review', $review);

        return view('reviews.edit', ['review' => $review]);
    }

    public function update(Review $review)
    {
        Gate::authorize('modifier-review', $review);

        $review->update($this->valider());

        return redirect('/albums/'.$review->album_id)->with('succes', 'Critique modifiée.');
    }

    public function destroy(Review $review)
    {
        Gate::authorize('modifier-review', $review);

        $review->delete();

        return redirect('/albums/'.$review->album_id)->with('succes', 'Critique supprimée.');
    }

    // Mêmes règles pour l'ajout et la modification
    private function valider()
    {
        return request()->validate([
            'note' => 'required|integer|between:1,5',
            'titre' => 'required|string|max:255',
            'contenu' => 'required|string|max:5000',
        ]);
    }
}
