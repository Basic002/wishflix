<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    /**
     * US1 : la wishlist de l'utilisateur connecté, relations chargées d'avance (pas de N+1).
     */
    public function index(Request $request): View
    {
        $games = $request->user()
            ->wishlist()
            ->with(['category', 'platforms'])
            ->get();

        return view('wishlist', ['games' => $games]);
    }

    /**
     * A6 : ajoute un jeu à la wishlist de l'utilisateur connecté, sans doublon.
     * L'utilisateur vient de la session ($request->user()), jamais du formulaire.
     */
    public function store(Request $request, Game $game): RedirectResponse
    {
        $request->user()->wishlist()->syncWithoutDetaching([$game->id]);

        return back()->with('success', 'Jeu ajouté à votre wishlist !');
    }

    /**
     * US1 : retire un jeu de la wishlist de l'utilisateur connecté.
     */
    public function destroy(Request $request, Game $game): RedirectResponse
    {
        $request->user()->wishlist()->detach($game->id);

        return back()->with('success', 'Jeu retiré de votre wishlist.');
    }
}
