<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGameRequest;
use App\Http\Requests\UpdateGameRequest;
use App\Models\Category;
use App\Models\Game;
use App\Models\Platform;
use App\Services\GameService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function __construct(private GameService $games) {}
    /**
     * Display a listing of games in the catalogue.
     */
    public function index(Request $request): View
    {
        // 1. Jeu à la une (A1 / Défi 1 / Bonus 1)
        $featured = Game::with(['category', 'platforms'])
            ->where('featured', true)
            ->orderByDesc('id')
            ->first();

        // 2. Podium des 6 jeux les mieux notés (A1)
        $topRated = Game::with(['category', 'platforms'])
            ->orderByDesc('rating')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        // 3. Catalogue filtrable par catégorie et recherche par titre avec pagination (A2, A4, A6, US1, US2)
        $games = Game::query()
            ->with(['category', 'platforms'])
            ->when($request->query('category'), fn ($query, $id) =>
                $query->where('category_id', $id))
            ->when($request->query('search'), function ($query, $search) {
                $search = trim($search);
                $words = array_filter(preg_split('/[\s\-_]+/', $search));

                $query->where(function ($q) use ($words, $search) {
                    // 1. Recherche globale directe (ex: 'Witcher')
                    $q->where('title', 'like', "%{$search}%");

                    // 2. Tolérance multi-mots (ex: 'spider man' matche 'Spider-Man')
                    if (count($words) > 1) {
                        $q->orWhere(function ($sub) use ($words) {
                            foreach ($words as $word) {
                                $sub->where('title', 'like', "%{$word}%");
                            }
                        });
                    }

                    // 3. Tolérance sans séparateurs (ex: 'spiderman' matche 'Spider-Man')
                    $cleanSearch = preg_replace('/[^a-zA-Z0-9]/', '', $search);
                    if (!empty($cleanSearch)) {
                        $q->orWhereRaw("REPLACE(REPLACE(REPLACE(REPLACE(title, ' ', ''), '-', ''), \"'\", ''), ':', '') LIKE ?", ["%{$cleanSearch}%"]);
                    }
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        // 4. Catégories avec comptage (A2, A5) et moyennes pour le bonus US3
        $categories = Category::withCount('games')->get();
        $topCategories = Category::withAvg('games', 'rating')->orderByDesc('games_avg_rating')->get();

        // 5. Jeux tendance pour le grand carrousel 3D Hero (toujours 6 jeux)
        $featuredGames = $topRated;

        // 6. US2 : identifiants de la wishlist de l'utilisateur, en une seule requête ([] pour un invité)
        $wishlistIds = $request->user()?->wishlist()->pluck('games.id')->all() ?? [];

        return view('home', [
            'games' => $games,
            'categories' => $categories,
            'topCategories' => $topCategories,
            'featured' => $featured,
            'featuredGames' => $featuredGames,
            'topRated' => $topRated,
            'topRatedGames' => $topRated,
            'wishlistIds' => $wishlistIds,
            'rpgGames' => Game::with(['category', 'platforms'])->whereHas('category', fn ($q) => $q->where('name', 'RPG'))->orderByDesc('rating')->orderByDesc('id')->get(),
            'actionGames' => Game::with(['category', 'platforms'])->whereHas('category', fn ($q) => $q->where('name', 'Action'))->orderByDesc('rating')->orderByDesc('id')->get(),
            'adventureGames' => Game::with(['category', 'platforms'])->whereHas('category', fn ($q) => $q->where('name', 'Aventure'))->orderByDesc('rating')->orderByDesc('id')->get(),
        ]);
    }

    /**
     * Show the form for creating a new game.
     */
    public function create(): View
    {
        return view('games.create', [
            'categories' => Category::all(),
            'platforms' => Platform::all(),
        ]);
    }

    /**
     * Store a newly created game in storage.
     */
    public function store(StoreGameRequest $request)
    {
        $game = $this->games->create($request->validated(), $request->file('cover'));

        return redirect()->route('games.show', $game)->with('success', 'Jeu créé !');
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

    /**
     * Show the form for editing the specified game.
     */
    public function edit(Game $game): View
    {
        $game->load(['category', 'platforms']);

        return view('games.edit', [
            'game' => $game,
            'categories' => Category::all(),
            'platforms' => Platform::all(),
        ]);
    }

    /**
     * Update the specified game in storage.
     */
    public function update(UpdateGameRequest $request, Game $game)
    {
        $this->games->update($game, $request->validated(), $request->file('cover'));

        return redirect()->route('games.show', $game)->with('success', 'Jeu mis à jour !');
    }

    /**
     * Remove the specified game from storage.
     */
    public function destroy(Game $game)
    {
        $this->games->delete($game);

        return redirect()->route('home')->with('success', 'Jeu supprimé !');
    }
}
