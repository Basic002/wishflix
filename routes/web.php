<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\PlatformController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

// Accueil & Catalogue
Route::get('/', [GameController::class, 'index'])->name('home');

// Back-office du catalogue : invité -> /login, joueur -> 403, admin -> accès
Route::middleware(['auth', 'can:admin'])->group(function () {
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

// Wishlist de l'utilisateur connecté (A6) : tout utilisateur connecté, admin ou non
Route::middleware('auth')->group(function () {
    Route::post('/wishlist/{game}', [WishlistController::class, 'store'])->name('wishlist.store');
});

// Wishlist interactive (en session, remplacée en Partie B)
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
Route::post('/wishlist/toggle/{id}', [WishlistController::class, 'toggle'])
    ->whereNumber('id')
    ->name('wishlist.toggle');
Route::delete('/wishlist/{id}', [WishlistController::class, 'remove'])
    ->whereNumber('id')
    ->name('wishlist.remove');

// Connexion 1-clic au compte démo (login / logout sont fournis par Breeze dans routes/auth.php)
Route::post('/login/demo', [AuthController::class, 'demoLogin'])
    ->middleware('guest')
    ->name('login.demo');

require __DIR__.'/auth.php';
