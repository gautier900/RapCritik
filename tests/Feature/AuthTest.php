<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_pages_connexion_et_inscription_s_affichent(): void
    {
        $this->get('/login')->assertOk()->assertSee('Connexion');
        $this->get('/register')->assertOk()->assertSee('Inscription');
    }

    public function test_inscription_cree_un_compte_non_admin_et_connecte(): void
    {
        $this->post('/register', [
            'name' => 'Ethan',
            'email' => 'ethan@test.fr',
            'password' => 'motdepasse',
            'password_confirmation' => 'motdepasse',
        ])->assertRedirect('/');

        $user = User::where('email', 'ethan@test.fr')->first();
        $this->assertNotNull($user);
        $this->assertFalse($user->is_admin);
        $this->assertNotEquals('motdepasse', $user->password);
        $this->assertAuthenticatedAs($user);
    }

    public function test_inscription_invalide_affiche_les_erreurs(): void
    {
        $this->post('/register', [
            'name' => '',
            'email' => 'pas-un-email',
            'password' => 'court',
            'password_confirmation' => 'autre',
        ])->assertSessionHasErrors(['name', 'email', 'password']);

        $this->assertGuest();
    }

    public function test_connexion_et_deconnexion(): void
    {
        $user = User::factory()->create(['email' => 'a@test.fr']);

        $this->post('/login', ['email' => 'a@test.fr', 'password' => 'password'])
            ->assertRedirect('/');
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_mauvais_mot_de_passe_refuse(): void
    {
        User::factory()->create(['email' => 'a@test.fr']);

        $this->post('/login', ['email' => 'a@test.fr', 'password' => 'faux'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_navbar_change_selon_la_connexion(): void
    {
        $this->get('/')->assertSee('Connexion')->assertDontSee('Déconnexion');

        $this->actingAs(User::factory()->create())->get('/')
            ->assertSee('Déconnexion')->assertDontSee('Inscription');
    }
}
