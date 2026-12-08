<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Artiste extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'ville', 'bio', 'photo_url'];

    public function albums(): HasMany
    {
        return $this->hasMany(Album::class);
    }
}
