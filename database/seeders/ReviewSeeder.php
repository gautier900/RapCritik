<?php

namespace Database\Seeders;

use App\Models\Album;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        // Chaque album reçoit quelques critiques d'utilisateurs différents
        foreach (Album::all() as $album) {
            foreach ($users->random(3) as $user) {
                Review::factory()->create([
                    'user_id' => $user->id,
                    'album_id' => $album->id,
                ]);
            }
        }
    }
}
