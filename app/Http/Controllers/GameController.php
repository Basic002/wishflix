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
    public function index(Request $request): View
    {
        $featured = Game::with(['category', 'platforms'])
            ->where('featured', true)
            ->orderByDesc('id')
            ->first();

        $topRated = Game::with(['category', 'platforms'])
            ->orderByDesc('rating')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        $games = Game::query()
            ->with(['category', 'platforms'])
            ->when($request->query('category'), fn ($query, $id) =>
                $query->where('category_id', $id))
            ->when($request->query('search'), function ($query, $search) {
                $search = trim($search);
                $words = array_filter(preg_split('/[\s\-_]+/', $search));

                $query->where(function ($q) use ($words, $search) {
                    $q->where('title', 'like', "%{$search}%");

                    if (count($words) > 1) {
                        $q->orWhere(function ($sub) use ($words) {
                            foreach ($words as $word) {
                                $sub->where('title', 'like', "%{$word}%");
                            }
                        });
                    }

                    $cleanSearch = preg_replace('/[^a-zA-Z0-9]/', '', $search);
                    if (!empty($cleanSearch)) {
                        $q->orWhereRaw("REPLACE(REPLACE(REPLACE(REPLACE(title, ' ', ''), '-', ''), \"'\", ''), ':', '') LIKE ?", ["%{$cleanSearch}%"]);
                    }
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $categories = Category::withCount('games')->get();
        $topCategories = Category::withAvg('games', 'rating')->orderByDesc('games_avg_rating')->get();

        $featuredGames = $topRated;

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

    public function create(): View
    {
        return view('games.create', [
            'categories' => Category::all(),
            'platforms' => Platform::all(),
        ]);
    }

    public function store(StoreGameRequest $request)
    {
        $game = $this->games->create($request->validated(), $request->file('cover'));

        return redirect()->route('games.show', $game)->with('success', 'Jeu créé !');
    }

    public function show(int $id): View
    {
        $game = Game::with(['category', 'platforms'])->findOrFail($id);

        return view('game-detail', [
            'game' => $game,
        ]);
    }

    public function edit(Game $game): View
    {
        $game->load(['category', 'platforms']);

        return view('games.edit', [
            'game' => $game,
            'categories' => Category::all(),
            'platforms' => Platform::all(),
        ]);
    }

    public function update(UpdateGameRequest $request, Game $game)
    {
        $this->games->update($game, $request->validated(), $request->file('cover'));

        return redirect()->route('games.show', $game)->with('success', 'Jeu mis à jour !');
    }

    public function destroy(Game $game)
    {
        $this->games->delete($game);

        return redirect()->route('home')->with('success', 'Jeu supprimé !');
    }
}
