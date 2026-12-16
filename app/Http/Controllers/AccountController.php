<?php

namespace App\Http\Controllers;

use App\Http\Requests\AccountUpdateRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function edit(Request $request): View
    {
        return view('account', [
            'user' => $request->user(),
            'wishlistCount' => $request->user()->wishlist()->count(),
        ]);
    }

    public function update(AccountUpdateRequest $request): RedirectResponse
    {
        $request->user()->update($request->validated());

        return redirect()->route('account.edit')->with('success', 'Vos informations ont été mises à jour.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('deleteAccount', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        if ($user->is_admin && User::where('is_admin', true)->count() === 1) {
            return redirect()->route('account.edit')
                ->with('error', 'Vous êtes le seul administrateur : votre compte ne peut pas être supprimé.');
        }

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('info', 'Votre compte a été supprimé.');
    }
}
