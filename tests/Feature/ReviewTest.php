<?php

namespace Tests\Feature;

use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    private array $saisie = ['note' => 5, 'titre' => 'Super', 'contenu' => 'Un classique.'];

    private function creerReview(User $user): Review
    {
        return Review::factory()->create([
            'user_id' => $user->id,
            'album_id' => $this->creerAlbum()->id,
        ]);
    }

    public function test_un_visiteur_est_renvoye_vers_la_connexion(): void
    {
        $album = $this->creerAlbum();

        $this->get('/albums/'.$album->id.'/reviews/create')->assertRedirect('/login');
        $this->post('/albums/'.$album->id.'/reviews', $this->saisie)->assertRedirect('/login');
        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_un_utilisateur_publie_une_critique(): void
    {
        $user = User::factory()->create();
        $album = $this->creerAlbum();

        $this->actingAs($user)->get('/albums/'.$album->id.'/reviews/create')->assertOk();
        $this->post('/albums/'.$album->id.'/reviews', $this->saisie)->assertRedirect('/albums/'.$album->id);

        $this->assertDatabaseHas('reviews', $this->saisie + ['user_id' => $user->id, 'album_id' => $album->id]);
    }

    public function test_une_critique_invalide_est_refusee(): void
    {
        $album = $this->creerAlbum();

        $this->actingAs(User::factory()->create())
            ->post('/albums/'.$album->id.'/reviews', ['note' => 6, 'titre' => '', 'contenu' => ''])
            ->assertSessionHasErrors(['note', 'titre', 'contenu']);
        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_l_auteur_modifie_et_supprime_sa_critique(): void
    {
        $user = User::factory()->create();
        $review = $this->creerReview($user);

        $this->actingAs($user)->get('/albums/'.$review->album_id)->assertSee('/reviews/'.$review->id.'/edit');
        $this->get('/reviews/'.$review->id.'/edit')->assertOk()->assertSee($review->titre);
        $this->patch('/reviews/'.$review->id, $this->saisie)->assertRedirect('/albums/'.$review->album_id);
        $this->assertDatabaseHas('reviews', $this->saisie + ['id' => $review->id]);

        $this->delete('/reviews/'.$review->id)->assertRedirect('/albums/'.$review->album_id);
        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_personne_ne_touche_a_la_critique_d_un_autre(): void
    {
        $review = $this->creerReview(User::factory()->create());

        // Visiteur
        $this->get('/reviews/'.$review->id.'/edit')->assertForbidden();
        $this->delete('/reviews/'.$review->id)->assertForbidden();

        // Autre utilisateur
        $this->actingAs(User::factory()->create());
        $this->get('/albums/'.$review->album_id)->assertDontSee('/reviews/'.$review->id.'/edit');
        $this->get('/reviews/'.$review->id.'/edit')->assertForbidden();
        $this->patch('/reviews/'.$review->id, $this->saisie)->assertForbidden();
        $this->delete('/reviews/'.$review->id)->assertForbidden();

        $this->assertDatabaseHas('reviews', ['id' => $review->id, 'contenu' => $review->contenu]);
    }
}
