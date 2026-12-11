<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\PlatformController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

// Accueil & Catalogue
Route::get('/', [GameController::class, 'index'])->name('home');

// Administration du catalogue : réservée aux utilisateurs connectés
Route::middleware('auth')->group(function () {
    // CRUD des jeux (A5 : Route::resource)
    Route::resource('games', GameController::class)->except(['index', 'show']);

    // CRUD des catégories (Partie B - US1)
    Route::resource('categories', CategoryController::class)->except(['show']);

    // CRUD des plateformes (Partie B - US2)
    Route::resource('platforms', PlatformController::class)->except(['show']);
});

// Fiche détaillée d'un jeu
Route::get('/game/{id}', [GameController::class, 'show'])
    ->whereNumber('id')
    ->name('games.show');

// Wishlist interactive
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
Route::post('/wishlist/toggle/{id}', [WishlistController::class, 'toggle'])
    ->whereNumber('id')
    ->name('wishlist.toggle');
Route::delete('/wishlist/{id}', [WishlistController::class, 'remove'])
    ->whereNumber('id')
    ->name('wishlist.remove');

// Authentification & Compte démo
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.post');
Route::post('/login/demo', [AuthController::class, 'demoLogin'])->name('login.demo');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
