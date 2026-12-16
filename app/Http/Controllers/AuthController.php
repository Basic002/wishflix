<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function demoLogin(Request $request): RedirectResponse
    {
        $demoUser = User::where('email', 'demo@wishflix.com')->firstOrFail();

        Auth::login($demoUser);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'Connecté avec succès avec le compte démo !');
    }
}
