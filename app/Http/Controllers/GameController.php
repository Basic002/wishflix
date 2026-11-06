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

        if ($featuredGames->isEmpty()) {
            $featuredGames = $allGames->take(6);
        }

        return view('home', [
            'games' => $allGames,
            'featuredGames' => $featuredGames,
            'rpgGames' => $allGames->filter(fn ($g) => $g->category?->name === 'RPG')->values(),
            'actionGames' => $allGames->filter(fn ($g) => $g->category?->name === 'Action')->values(),
            'adventureGames' => $allGames->filter(fn ($g) => $g->category?->name === 'Aventure')->values(),
            'topRatedGames' => $allGames->sortByDesc('rating')->take(10)->values(),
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
