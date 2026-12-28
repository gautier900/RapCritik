<?php

namespace Tests\Feature;

use App\Models\Album;
use App\Models\Artiste;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function verifierToutInterdit(Album $album): void
    {
        $this->get('/')->assertDontSee('href="/admin"', false);
        $this->get('/admin')->assertForbidden();

        $ids = [
            'artistes' => $album->artiste_id,
            'albums' => $album->id,
            'genres' => $album->genre_id,
        ];
        foreach ($ids as $url => $id) {
            $this->get("/$url/create")->assertForbidden();
            $this->post("/$url")->assertForbidden();
            $this->get("/$url/$id/edit")->assertForbidden();
            $this->patch("/$url/$id")->assertForbidden();
            $this->delete("/$url/$id")->assertForbidden();
        }

        $this->assertDatabaseCount('albums', 1);
    }

    public function test_un_visiteur_n_a_pas_acces_a_l_admin(): void
    {
        $this->verifierToutInterdit($this->creerAlbum());
    }

    public function test_un_utilisateur_n_a_pas_acces_a_l_admin(): void
    {
        $album = $this->creerAlbum();
        $this->actingAs(User::factory()->create());

        $this->verifierToutInterdit($album);
    }

    public function test_l_admin_gere_les_artistes(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $this->get('/')->assertSee('href="/admin"', false);
        $this->get('/artistes/create')->assertOk();
        $this->post('/artistes', ['nom' => ''])->assertSessionHasErrors('nom');
        $this->post('/artistes', ['nom' => 'Booba', 'photo_url' => ''])->assertSessionHasNoErrors();
        $artiste = Artiste::where('nom', 'Booba')->first();

        $this->get('/artistes/'.$artiste->id.'/edit')->assertOk()->assertSee('Booba');
        $this->patch('/artistes/'.$artiste->id, ['nom' => 'B2O', 'ville' => 'Boulogne']);
        $this->assertDatabaseHas('artistes', ['nom' => 'B2O', 'ville' => 'Boulogne']);

        $this->delete('/artistes/'.$artiste->id)->assertRedirect('/admin');
        $this->assertDatabaseCount('artistes', 0);
    }

    public function test_l_admin_gere_les_albums(): void
    {
        $album = $this->creerAlbum();
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $saisie = [
            'titre' => 'Nouvel album',
            'date_sortie' => '2020-01-31',
            'pochette_url' => 'https://exemple.fr/pochette.jpg',
            'artiste_id' => $album->artiste_id,
            'genre_id' => $album->genre_id,
        ];

        $this->get('/admin')->assertOk()->assertSee('Album test');
        $this->get('/albums/create')->assertOk();
        $this->post('/albums', ['titre' => 'X', 'date_sortie' => 'abc', 'pochette_url' => 'abc', 'artiste_id' => 999])
            ->assertSessionHasErrors(['date_sortie', 'pochette_url', 'artiste_id', 'genre_id']);
        $this->post('/albums', $saisie)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('albums', $saisie);

        $this->get('/albums/'.$album->id.'/edit')->assertOk()->assertSee('Album test');
        $this->patch('/albums/'.$album->id, ['titre' => 'Titre corrigé'] + $saisie);
        $this->assertDatabaseHas('albums', ['id' => $album->id, 'titre' => 'Titre corrigé']);

        $this->delete('/albums/'.$album->id)->assertRedirect('/admin');
        $this->assertDatabaseMissing('albums', ['id' => $album->id]);
    }

    public function test_l_admin_gere_les_genres(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $this->get('/genres/create')->assertOk();
        $this->post('/genres', ['nom' => ''])->assertSessionHasErrors('nom');
        $this->post('/genres', ['nom' => 'Drill'])->assertRedirect('/admin');
        $genre = Genre::where('nom', 'Drill')->first();

        $this->get('/genres/'.$genre->id.'/edit')->assertOk()->assertSee('Drill');
        $this->patch('/genres/'.$genre->id, ['nom' => 'UK Drill']);
        $this->assertDatabaseHas('genres', ['nom' => 'UK Drill']);

        $this->delete('/genres/'.$genre->id)->assertRedirect('/admin');
        $this->assertDatabaseCount('genres', 0);
    }
}
