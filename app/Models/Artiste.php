<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Artiste extends Model
{
    protected $fillable = ['nom', 'ville', 'bio', 'photo_url'];

    public function albums(): HasMany
    {
        return $this->hasMany(Album::class);
    }
}
