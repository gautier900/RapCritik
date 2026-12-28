<?php

namespace Tests;

use App\Models\Album;
use App\Models\Artiste;
use App\Models\Genre;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function creerAlbum(): Album
    {
        $artiste = Artiste::create(['nom' => 'IAM', 'ville' => 'Marseille']);
        $genre = Genre::create(['nom' => 'Rap old school']);

        return Album::create([
            'titre' => 'Album test',
            'date_sortie' => '1997-03-18',
            'artiste_id' => $artiste->id,
            'genre_id' => $genre->id,
        ]);
    }
}
