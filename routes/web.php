<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

// Accueil & Catalogue
Route::get('/', [GameController::class, 'index'])->name('home');

// Création de jeu (A1)
Route::get('/games/create', [GameController::class, 'create'])->name('games.create');
Route::post('/games', [GameController::class, 'store'])->name('games.store');

// Édition & Suppression de jeu (A4)
Route::get('/games/{id}/edit', [GameController::class, 'edit'])->whereNumber('id')->name('games.edit');
Route::put('/games/{id}', [GameController::class, 'update'])->whereNumber('id')->name('games.update');
Route::delete('/games/{id}', [GameController::class, 'destroy'])->whereNumber('id')->name('games.destroy');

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
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/login/demo', [AuthController::class, 'demoLogin'])->name('login.demo');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
