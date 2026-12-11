<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Affiche la vue de connexion.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('login');
    }

    /**
     * Traite la tentative de connexion standard.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('home'))->with('success', 'Ravi de vous revoir sur WishFlix !');
        }

        return back()->withErrors([
            'email' => 'Identifiants invalides. Utilisez demo@wishflix.com et demo1234.',
        ])->onlyInput('email');
    }

    /**
     * Connexion directe 1-clic avec le compte de démonstration.
     */
    public function demoLogin(Request $request): RedirectResponse
    {
        $demoUser = User::firstOrCreate(
            ['email' => 'demo@wishflix.com'],
            [
                'name' => 'Utilisateur Démo',
                'password' => Hash::make('demo1234'),
            ]
        );

        Auth::login($demoUser);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'Connecté avec succès avec le compte démo !');
    }

    /**
     * Déconnecte l'utilisateur.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('info', 'Vous avez été déconnecté.');
    }
}
