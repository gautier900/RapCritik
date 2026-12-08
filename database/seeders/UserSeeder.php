<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Compte administrateur (mot de passe : password)
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@rapcritik.test',
            'is_admin' => true,
        ]);

        // Compte utilisateur de test (mot de passe : password)
        User::factory()->create([
            'name' => 'Utilisateur Test',
            'email' => 'user@rapcritik.test',
        ]);

        User::factory()->count(5)->create();
    }
}
