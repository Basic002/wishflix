<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    /**
     * Affiche la liste des jeux présents dans la wishlist.
     */
    public function index(): View
    {
        $wishlistIds = session()->get('wishlist', [1, 2, 3]);
        $games = Game::with(['category', 'platforms'])
            ->whereIn('id', $wishlistIds)
            ->get();

        return view('wishlist', [
            'games' => $games,
            'count' => count($wishlistIds),
            'wishlistIds' => $wishlistIds,
        ]);
    }

    /**
     * Ajoute ou supprime un jeu de la wishlist (Toggle dynamique).
     */
    public function toggle(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $game = Game::findOrFail($id);
        $wishlist = session()->get('wishlist', [1, 2, 3]);

        if (in_array($id, $wishlist)) {
            $wishlist = array_values(array_filter($wishlist, fn ($item) => (int)$item !== (int)$id));
            $inWishlist = false;
            $message = "« {$game->title} » a été retiré de votre wishlist.";
        } else {
            $wishlist[] = (int)$id;
            $inWishlist = true;
            $message = "« {$game->title} » a été ajouté à votre wishlist !";
        }

        session()->put('wishlist', $wishlist);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'in_wishlist' => $inWishlist,
                'count' => count($wishlist),
                'game_id' => $id,
                'title' => $game->title,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Supprime explicitement un jeu de la wishlist.
     */
    public function remove(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $wishlist = session()->get('wishlist', [1, 2, 3]);
        $wishlist = array_values(array_filter($wishlist, fn ($item) => (int)$item !== (int)$id));
        session()->put('wishlist', $wishlist);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'in_wishlist' => false,
                'count' => count($wishlist),
                'game_id' => $id,
                'message' => 'Jeu retiré de votre wishlist.',
            ]);
        }

        return back()->with('info', 'Jeu retiré de votre liste.');
    }
}
