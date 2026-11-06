<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Game;
use Illuminate\Contracts\View\View;

class GameController extends Controller
{
    /**
     * Display a listing of games in the catalogue.
     */
    public function index(): View
    {
        $allGames = Game::with(['category', 'platforms'])->get();
        $categories = Category::withCount('games')->get();
        $featuredGames = $allGames->where('featured', true)->values();

        // Si aucun jeu en featured, on prend les 5 premiers
        if ($featuredGames->isEmpty()) {
            $featuredGames = $allGames->take(5);
        }

        // Regroupements par catégorie pour les rangées thématiques
        $rpgGames = $allGames->filter(fn ($g) => $g->category?->name === 'RPG')->values();
        $actionGames = $allGames->filter(fn ($g) => $g->category?->name === 'Action')->values();
        $adventureGames = $allGames->filter(fn ($g) => $g->category?->name === 'Aventure')->values();
        $topRatedGames = $allGames->sortByDesc('rating')->take(10)->values();

        return view('home', [
            'games' => $allGames,
            'featuredGames' => $featuredGames,
            'rpgGames' => $rpgGames,
            'actionGames' => $actionGames,
            'adventureGames' => $adventureGames,
            'topRatedGames' => $topRatedGames,
            'categories' => $categories,
        ]);
    }

    /**
     * Display the specified game.
     */
    public function show(int $id): View
    {
        $game = Game::with(['category', 'platforms'])->findOrFail($id);

        return view('game-detail', [
            'game' => $game,
        ]);
    }
}
