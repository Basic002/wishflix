<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\PlatformController;
use App\Http\Controllers\WishlistController;
use App\Models\Game;
use Illuminate\Support\Facades\Route;

// Accueil & Catalogue
Route::get('/', [GameController::class, 'index'])->name('home');

// Back-office des jeux (Bonus 3 : GamePolicy) : invité -> /login, joueur -> 403, admin -> accès
Route::middleware('auth')->group(function () {
    Route::resource('games', GameController::class)
        ->except(['index', 'show'])
        ->middlewareFor(['create', 'store'], 'can:create,'.Game::class)
        ->middlewareFor(['edit', 'update'], 'can:update,game')
        ->middlewareFor('destroy', 'can:delete,game');
});

// Back-office des catégories et plateformes (Bonus 2) : Gate admin
Route::middleware(['auth', 'can:admin'])->group(function () {
    // CRUD des catégories (Partie B - US1)
    Route::resource('categories', CategoryController::class)->except(['show']);

    // CRUD des plateformes (Partie B - US2)
    Route::resource('platforms', PlatformController::class)->except(['show']);
});

// Fiche détaillée d'un jeu
Route::get('/game/{id}', [GameController::class, 'show'])
    ->whereNumber('id')
    ->name('games.show');

// Wishlist de l'utilisateur connecté (A6, US1) : tout utilisateur connecté, admin ou non
Route::middleware('auth')->group(function () {
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
    Route::post('/wishlist/{game}', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/wishlist/{game}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');
});

// Connexion 1-clic au compte démo (login / logout sont fournis par Breeze dans routes/auth.php)
Route::post('/login/demo', [AuthController::class, 'demoLogin'])
    ->middleware('guest')
    ->name('login.demo');

require __DIR__.'/auth.php';
