<?php

namespace Database\Seeders;

use App\Models\Artiste;
use Illuminate\Database\Seeder;

class ArtisteSeeder extends Seeder
{
    public function run(): void
    {
        $artistes = [
            ['nom' => 'IAM', 'ville' => 'Marseille', 'bio' => 'Groupe marseillais fondé au début des années 1990, pilier du rap français.'],
            ['nom' => 'MC Solaar', 'ville' => 'Paris', 'bio' => 'Rappeur connu pour son écriture poétique et jouant sur les mots.'],
            ['nom' => 'Booba', 'ville' => 'Boulogne-Billancourt', 'bio' => 'Figure majeure du rap français depuis les années 2000, d\'abord au sein de Lunatic.'],
            ['nom' => 'Orelsan', 'ville' => 'Caen', 'bio' => 'Rappeur et réalisateur normand, auteur d\'albums très narratifs.'],
            ['nom' => 'Nekfeu', 'ville' => 'Paris', 'bio' => 'Rappeur du collectif 1995 et de l\'Entourage, connu pour sa technique.'],
            ['nom' => 'PNL', 'ville' => 'Corbeil-Essonnes', 'bio' => 'Duo de frères de l\'Essonne, à l\'univers mélancolique et très visuel.'],
            ['nom' => 'Jul', 'ville' => 'Marseille', 'bio' => 'Rappeur marseillais très prolifique, auto-produit.'],
        ];

        foreach ($artistes as $artiste) {
            Artiste::create($artiste);
        }
    }
}
