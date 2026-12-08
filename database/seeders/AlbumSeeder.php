<?php

namespace Database\Seeders;

use App\Models\Album;
use App\Models\Artiste;
use App\Models\Genre;
use Illuminate\Database\Seeder;

class AlbumSeeder extends Seeder
{
    // Les dates de sortie sont approximatives (données de démo)
    public function run(): void
    {
        $albums = [
            ['IAM', 'L\'école du micro d\'argent', '1997-03-18', 'Rap old school'],
            ['MC Solaar', 'Qui sème le vent récolte le tempo', '1991-05-01', 'Rap conscient'],
            ['Booba', 'Temps mort', '2002-02-12', 'Rap hardcore'],
            ['Booba', 'Ouest Side', '2006-09-18', 'Rap hardcore'],
            ['Orelsan', 'Le chant des sirènes', '2011-09-26', 'Rap alternatif'],
            ['Orelsan', 'La fête est finie', '2017-10-20', 'Rap alternatif'],
            ['Nekfeu', 'Feu', '2015-06-01', 'Rap conscient'],
            ['Nekfeu', 'Cyborg', '2016-11-18', 'Rap alternatif'],
            ['PNL', 'Dans la légende', '2016-09-09', 'Cloud rap'],
            ['PNL', 'Deux frères', '2019-04-05', 'Cloud rap'],
            ['Jul', 'L\'ovni', '2016-12-02', 'Trap'],
        ];

        foreach ($albums as [$nomArtiste, $titre, $date, $nomGenre]) {
            $artiste = Artiste::where('nom', $nomArtiste)->first();
            $genre = Genre::where('nom', $nomGenre)->first();

            Album::create([
                'titre' => $titre,
                'date_sortie' => $date,
                'artiste_id' => $artiste->id,
                'genre_id' => $genre->id,
            ]);
        }
    }
}
