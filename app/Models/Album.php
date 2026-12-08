<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Album extends Model
{
    use HasFactory;

    protected $fillable = ['titre', 'date_sortie', 'pochette_url', 'artiste_id', 'genre_id'];

    public function artiste(): BelongsTo
    {
        return $this->belongsTo(Artiste::class);
    }

    public function genre(): BelongsTo
    {
        return $this->belongsTo(Genre::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // Utilisateurs qui ont cet album en favori
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favoris');
    }

    // Moyenne des notes calculée en PHP (pas de withAvg)
    public function moyenne(): ?float
    {
        $total = 0;
        $nombre = 0;
        foreach ($this->reviews as $review) {
            $total += $review->note;
            $nombre++;
        }

        return $nombre > 0 ? round($total / $nombre, 1) : null;
    }
}
