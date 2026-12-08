<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    // user_id et album_id sont fournis par le seeder
    public function definition(): array
    {
        return [
            'note' => fake()->numberBetween(1, 5),
            'titre' => fake()->sentence(4),
            'contenu' => fake()->paragraph(),
        ];
    }
}
