<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FavoriTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_visiteur_est_renvoye_vers_la_connexion(): void
    {
        $album = $this->creerAlbum();

        $this->get('/favoris')->assertRedirect('/login');
        $this->post('/albums/'.$album->id.'/favoris')->assertRedirect('/login');
        $this->delete('/albums/'.$album->id.'/favoris')->assertRedirect('/login');
        $this->assertDatabaseCount('favoris', 0);
    }

    public function test_un_utilisateur_ajoute_et_retire_un_favori(): void
    {
        $album = $this->creerAlbum();
        $this->actingAs(User::factory()->create());

        // Deux ajouts : un seul favori enregistré
        $this->post('/albums/'.$album->id.'/favoris')->assertRedirect('/albums/'.$album->id);
        $this->post('/albums/'.$album->id.'/favoris');
        $this->assertDatabaseCount('favoris', 1);
        $this->get('/favoris')->assertOk()->assertSee('Album test');
        $this->get('/albums/'.$album->id)->assertSee('Retirer des favoris');

        $this->delete('/albums/'.$album->id.'/favoris');
        $this->assertDatabaseCount('favoris', 0);
        $this->get('/albums/'.$album->id)->assertSee('Ajouter aux favoris');
    }

    public function test_retirer_un_favori_ne_touche_pas_ceux_des_autres(): void
    {
        $album = $this->creerAlbum();
        $this->actingAs(User::factory()->create())->post('/albums/'.$album->id.'/favoris');

        $this->actingAs(User::factory()->create());
        $this->get('/favoris')->assertDontSee('Album test');
        $this->delete('/albums/'.$album->id.'/favoris');

        $this->assertDatabaseCount('favoris', 1);
    }
}
