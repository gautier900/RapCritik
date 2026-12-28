<?php

use App\Http\Controllers\AccueilController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\ArtisteController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FavoriController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AccueilController::class, 'index']);

// --- Authentification ---
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout']);

// --- Admin ---
// Ces routes sont avant /albums/{album} et /artistes/{artiste},
// sinon "create" serait pris pour un identifiant.
Route::get('/admin', [AdminController::class, 'index']);

Route::get('/artistes/create', [ArtisteController::class, 'create']);
Route::post('/artistes', [ArtisteController::class, 'store']);
Route::get('/artistes/{artiste}/edit', [ArtisteController::class, 'edit']);
Route::patch('/artistes/{artiste}', [ArtisteController::class, 'update']);
Route::delete('/artistes/{artiste}', [ArtisteController::class, 'destroy']);

Route::get('/albums/create', [AlbumController::class, 'create']);
Route::post('/albums', [AlbumController::class, 'store']);
Route::get('/albums/{album}/edit', [AlbumController::class, 'edit']);
Route::patch('/albums/{album}', [AlbumController::class, 'update']);
Route::delete('/albums/{album}', [AlbumController::class, 'destroy']);

Route::get('/genres/create', [GenreController::class, 'create']);
Route::post('/genres', [GenreController::class, 'store']);
Route::get('/genres/{genre}/edit', [GenreController::class, 'edit']);
Route::patch('/genres/{genre}', [GenreController::class, 'update']);
Route::delete('/genres/{genre}', [GenreController::class, 'destroy']);

// --- Pages publiques ---
Route::get('/albums', [AlbumController::class, 'index']);
Route::get('/albums/{album}', [AlbumController::class, 'show']);
Route::get('/artistes/{artiste}', [ArtisteController::class, 'show']);

// --- Critiques ---
Route::get('/albums/{album}/reviews/create', [ReviewController::class, 'create']);
Route::post('/albums/{album}/reviews', [ReviewController::class, 'store']);
Route::get('/reviews/{review}/edit', [ReviewController::class, 'edit']);
Route::patch('/reviews/{review}', [ReviewController::class, 'update']);
Route::delete('/reviews/{review}', [ReviewController::class, 'destroy']);

// --- Favoris ---
Route::get('/favoris', [FavoriController::class, 'index']);
Route::post('/albums/{album}/favoris', [FavoriController::class, 'store']);
Route::delete('/albums/{album}/favoris', [FavoriController::class, 'destroy']);
