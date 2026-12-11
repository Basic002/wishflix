@extends('layouts.app')

@section('title', 'WishFlix — S\'identifier')

@section('styles')
    @vite(['resources/css/login.css'])
@endsection

@section('content')
    <section class="wish-login" aria-labelledby="login-title">
        <div class="wish-login__card">
            <h1 id="login-title">S'identifier</h1>
            <p class="wish-login__intro">
                Connectez-vous pour gérer votre liste de jeux favoris et synchroniser vos préférences.
            </p>

            <!-- Formulaire de connexion classique -->
            <form class="wish-login__form" method="POST" action="{{ route('login') }}">
                @csrf

                <div>
                    <label class="block text-xs font-semibold text-neutral-400 mb-1.5" for="email">
                        E-mail
                    </label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        class="wish-login__input"
                        placeholder="nom@exemple.com"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                    />
                    @error('email')
                        <p class="label text-error text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-neutral-400 mb-1.5" for="password">
                        Mot de passe
                    </label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        class="wish-login__input"
                        placeholder="••••••••"
                        required
                        autocomplete="current-password"
                    />
                    @error('password')
                        <p class="label text-error text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <label class="label flex items-center gap-2 text-xs text-neutral-300 cursor-pointer">
                    <input type="checkbox" name="remember" value="1" class="checkbox checkbox-sm" @checked(old('remember')) />
                    Se souvenir de moi
                </label>

                <button class="wish-login__btn" type="submit">
                    S'identifier
                </button>
            </form>

            @guest
                <p class="mt-4 text-center text-xs text-neutral-400">
                    Pas encore de compte ?
                    <a class="text-white underline hover:text-[#E50914] transition-colors" href="{{ route('register') }}">Créer un compte</a>
                </p>
            @endguest

            <!-- Bouton rapide compte démo 1-clic -->
            <div class="mt-4 pt-4 border-t border-neutral-800">
                <form method="POST" action="{{ route('login.demo') }}">
                    @csrf
                    <button type="submit" class="w-full py-2.5 px-4 rounded bg-neutral-800 hover:bg-neutral-700 text-white font-bold text-xs flex items-center justify-center gap-2 transition-all border border-neutral-700 shadow-md hover:border-neutral-500">
                        <span class="text-amber-400">⚡</span>
                        <span>Connexion instantanée avec le compte Démo</span>
                    </button>
                </form>
            </div>

            <div class="wish-login__demo mt-4">
                <p class="font-bold text-white text-xs mb-1 uppercase tracking-wider text-[#E50914]">Identifiants de démonstration</p>
                <p class="text-xs"><strong>Email :</strong> demo@wishflix.com</p>
                <p class="text-xs"><strong>Mot de passe :</strong> demo1234</p>
            </div>

            <div class="mt-6 text-center">
                <a class="text-xs text-neutral-400 hover:text-white underline transition-colors" href="{{ route('home') }}">
                    ← Retourner au catalogue
                </a>
            </div>
        </div>
    </section>
@endsection
