<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    // user_id et album_id sont fournis par le seeder
    public function definition(): array
    {
        // Un avis par note, pour que le texte corresponde à la note
        $avis = [
            1 => ['Grosse déception', 'Je n\'ai pas accroché du tout, je ne le réécouterai pas.'],
            2 => ['Pas convaincu', 'Deux ou trois bons morceaux, mais l\'ensemble est trop long.'],
            3 => ['Correct sans plus', 'Un album agréable, avec du très bon et du moins bon.'],
            4 => ['Très bon album', 'De bonnes productions et des textes solides, je recommande.'],
            5 => ['Un classique', 'Rien à jeter, je l\'écoute en boucle depuis des semaines.'],
        ];
        $note = fake()->numberBetween(1, 5);

        return [
            'note' => $note,
            'titre' => $avis[$note][0],
            'contenu' => $avis[$note][1],
        ];
    }
}
