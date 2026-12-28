<?php

namespace Tests\Feature;

use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagesPubliquesTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_visiteur_peut_consulter_le_catalogue(): void
    {
        $album = $this->creerAlbum();

        $this->get('/')->assertOk()->assertSee('Album test');
        $this->get('/albums')->assertOk()->assertSee('Album test');
        $this->get('/artistes/'.$album->artiste_id)->assertOk()->assertSee('Marseille')->assertSee('Album test');
        $this->get('/albums/'.$album->id)->assertOk()
            ->assertSee('18/03/1997')
            ->assertSee('Pas encore noté')
            ->assertDontSee('Écrire une critique')
            ->assertDontSee('Ajouter aux favoris')
            ->assertDontSee('Modifier l\'album', false);
    }

    public function test_la_fiche_album_affiche_la_moyenne(): void
    {
        $album = $this->creerAlbum();
        foreach ([5, 4, 4] as $note) {
            Review::factory()->create([
                'note' => $note,
                'user_id' => User::factory()->create()->id,
                'album_id' => $album->id,
            ]);
        }

        $this->get('/albums/'.$album->id)->assertSee('4.3 / 5');
    }

    public function test_un_album_inconnu_renvoie_404(): void
    {
        $this->get('/albums/999')->assertNotFound();
    }
}
