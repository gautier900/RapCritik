<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AlbumFactory extends Factory
{
    // artiste_id et genre_id sont fournis par le seeder
    public function definition(): array
    {
        return [
            'titre' => fake()->words(3, true),
            'date_sortie' => fake()->date(),
            'pochette_url' => null,
        ];
    }
}
