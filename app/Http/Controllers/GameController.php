<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Game;
use App\Models\Platform;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class GameController extends Controller
{
    /**
     * Display a listing of games in the catalogue.
     */
    public function index(Request $request): View
    {
        // 1. Jeu à la une (A1 / Défi 1)
        $featured = Game::where('featured', true)->orderByDesc('id')->first()
            ?? Game::orderByDesc('rating')->orderByDesc('id')->first();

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

        // 5. Jeux à la une pour le grand carrousel 3D Hero
        $featuredGames = Game::with(['category', 'platforms'])
            ->where('featured', true)
            ->orderByDesc('rating')
            ->orderByDesc('id')
            ->get();

        if ($featuredGames->isEmpty()) {
            $featuredGames = $topRated;
        }

        return view('home', [
            'games' => $games,
            'categories' => $categories,
            'topCategories' => $topCategories,
            'featured' => $featured,
            'featuredGames' => $featuredGames,
            'topRated' => $topRated,
            'topRatedGames' => $topRated,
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
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'synopsis' => ['required', 'string'],
            'release_year' => ['required', 'integer', 'between:1970,2100'],
            'rating' => ['required', 'numeric', 'between:0,5'],
            'playtime_hours' => ['required', 'integer', 'min:0'],
            'cover_url' => ['required', 'url'],
            'status' => ['required', Rule::in(['released', 'upcoming', 'early_access'])],
            'category_id' => ['required', 'exists:categories,id'],
            'platform_ids' => ['nullable', 'array'],
            'platform_ids.*' => ['exists:platforms,id'],
            'featured' => ['boolean'],
        ]);

        $game = Game::create(Arr::except($validated, 'platform_ids'));
        $game->platforms()->sync($validated['platform_ids'] ?? []);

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
    public function edit(int $id): View
    {
        $game = Game::with(['category', 'platforms'])->findOrFail($id);

        return view('games.edit', [
            'game' => $game,
            'categories' => Category::all(),
            'platforms' => Platform::all(),
        ]);
    }

    /**
     * Update the specified game in storage.
     */
    public function update(Request $request, int $id)
    {
        $game = Game::findOrFail($id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'synopsis' => ['required', 'string'],
            'release_year' => ['required', 'integer', 'between:1970,2100'],
            'rating' => ['required', 'numeric', 'between:0,5'],
            'playtime_hours' => ['required', 'integer', 'min:0'],
            'cover_url' => ['required', 'url'],
            'status' => ['required', Rule::in(['released', 'upcoming', 'early_access'])],
            'category_id' => ['required', 'exists:categories,id'],
            'platform_ids' => ['nullable', 'array'],
            'platform_ids.*' => ['exists:platforms,id'],
            'featured' => ['boolean'],
        ]);

        $game->update(Arr::except($validated, 'platform_ids'));
        $game->platforms()->sync($validated['platform_ids'] ?? []);

        return redirect()->route('games.show', $game)->with('success', 'Jeu mis à jour !');
    }

    /**
     * Remove the specified game from storage.
     */
    public function destroy(int $id)
    {
        $game = Game::findOrFail($id);
        $game->platforms()->detach();
        $game->delete();

        return redirect()->route('home')->with('success', 'Jeu supprimé !');
    }
}
