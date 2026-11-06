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
        $games = Game::with(['category', 'platforms'])->get();
        $categories = Category::withCount('games')->get();

        return view('home', [
            'games' => $games,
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
