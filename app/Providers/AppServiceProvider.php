<?php

namespace App\Providers;

use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Seul l'auteur d'une critique peut la modifier ou la supprimer
        Gate::define('modifier-review', function (User $user, Review $review) {
            return $user->id === $review->user_id;
        });

        // Gestion du catalogue (artistes, albums, genres)
        Gate::define('est-admin', function (User $user) {
            return $user->is_admin;
        });
    }
}
