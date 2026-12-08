<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        $noms = ['Rap old school', 'Rap hardcore', 'Rap conscient', 'Trap', 'Cloud rap', 'Rap alternatif'];

        foreach ($noms as $nom) {
            Genre::create(['nom' => $nom]);
        }
    }
}
