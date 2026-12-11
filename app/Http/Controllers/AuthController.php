<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Connexion directe 1-clic avec le compte de démonstration (créé par UserSeeder).
     * La connexion classique et la déconnexion sont gérées par Breeze.
     */
    public function demoLogin(Request $request): RedirectResponse
    {
        $demoUser = User::where('email', 'demo@wishflix.com')->firstOrFail();

        Auth::login($demoUser);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'Connecté avec succès avec le compte démo !');
    }
}
