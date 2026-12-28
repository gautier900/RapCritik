<?php

namespace App\Http\Controllers;

use App\Models\Album;

class AccueilController extends Controller
{
    public function index()
    {
        // Les 4 albums sortis le plus récemment
        $albums = Album::orderBy('date_sortie', 'desc')->limit(4)->get();

        return view('accueil', ['albums' => $albums]);
    }
}
