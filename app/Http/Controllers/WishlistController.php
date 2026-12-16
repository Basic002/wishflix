<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(Request $request): View
    {
        $games = $request->user()
            ->wishlist()
            ->with(['category', 'platforms'])
            ->get();

        return view('wishlist', ['games' => $games]);
    }

    public function store(Request $request, Game $game): RedirectResponse|JsonResponse
    {
        $request->user()->wishlist()->syncWithoutDetaching([$game->id]);

        return $this->respond($request, $game, true, 'Jeu ajouté à votre wishlist !');
    }

    public function destroy(Request $request, Game $game): RedirectResponse|JsonResponse
    {
        $request->user()->wishlist()->detach($game->id);

        return $this->respond($request, $game, false, 'Jeu retiré de votre wishlist.');
    }

    private function respond(Request $request, Game $game, bool $inWishlist, string $message): RedirectResponse|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'game_id' => $game->id,
                'in_wishlist' => $inWishlist,
                'count' => $request->user()->wishlist()->count(),
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }
}
