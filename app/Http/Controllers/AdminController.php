<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Artiste;
use App\Models\Genre;
use Illuminate\Support\Facades\Gate;

class AdminController extends Controller
{
    public function index()
    {
        Gate::authorize('est-admin');

        return view('admin', [
            'artistes' => Artiste::all(),
            'albums' => Album::all(),
            'genres' => Genre::all(),
        ]);
    }
}
