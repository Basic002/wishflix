<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\PlatformController;
use App\Http\Controllers\WishlistController;
use App\Models\Game;
use Illuminate\Support\Facades\Route;

Route::get('/', [GameController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::resource('games', GameController::class)
        ->except(['index', 'show'])
        ->middlewareFor(['create', 'store'], 'can:create,'.Game::class)
        ->middlewareFor(['edit', 'update'], 'can:update,game')
        ->middlewareFor('destroy', 'can:delete,game');
});

Route::middleware(['auth', 'can:admin'])->group(function () {
    Route::resource('categories', CategoryController::class)->except(['show']);

    Route::resource('platforms', PlatformController::class)->except(['show']);
});

Route::get('/game/{id}', [GameController::class, 'show'])
    ->whereNumber('id')
    ->name('games.show');

Route::middleware('auth')->group(function () {
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
    Route::post('/wishlist/{game}', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/wishlist/{game}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');

    Route::get('/mon-compte', [AccountController::class, 'edit'])->name('account.edit');
    Route::patch('/mon-compte', [AccountController::class, 'update'])->name('account.update');
    Route::delete('/mon-compte', [AccountController::class, 'destroy'])->name('account.destroy');
});

Route::post('/login/demo', [AuthController::class, 'demoLogin'])
    ->middleware('guest')
    ->name('login.demo');

require __DIR__.'/auth.php';
