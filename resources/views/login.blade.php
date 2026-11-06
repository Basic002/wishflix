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
                Connectez-vous pour accéder à votre liste de jeux et vos préférences.
            </p>

            <form class="wish-login__form" method="GET" action="#" novalidate>
                <div>
                    <label class="block text-xs font-semibold text-neutral-400 mb-1.5" for="email">
                        E-mail ou numéro de mobile
                    </label>
                    <input
                        id="email"
                        type="email"
                        class="wish-login__input"
                        placeholder="nom@exemple.com"
                        value="demo@wishflix.com"
                    />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-neutral-400 mb-1.5" for="password">
                        Mot de passe
                    </label>
                    <input
                        id="password"
                        type="password"
                        class="wish-login__input"
                        placeholder="••••••••"
                        value="demo1234"
                    />
                </div>

                <button class="wish-login__btn" type="submit">
                    S'identifier
                </button>
            </form>

            <div class="wish-login__demo">
                <p class="font-bold text-white text-xs mb-1 uppercase tracking-wider text-[#E50914]">Compte de démonstration</p>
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
