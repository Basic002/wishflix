@extends('layouts.app')

@section('title', 'WishFlix — Créer un compte')

@section('styles')
    @vite(['resources/css/login.css'])
@endsection

@section('content')
    <section class="wish-login" aria-labelledby="register-title">
        <div class="wish-login__card">
            <h1 id="register-title">Créer un compte</h1>
            <p class="wish-login__intro">
                Rejoignez WishFlix pour commencer votre propre wishlist de jeux.
            </p>

            <form class="wish-login__form" method="POST" action="{{ route('register') }}">
                @csrf

                <div>
                    <label class="block text-xs font-semibold text-neutral-400 mb-1.5" for="name">
                        Nom
                    </label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        class="wish-login__input"
                        placeholder="Votre pseudo"
                        value="{{ old('name') }}"
                        required
                        autocomplete="name"
                    />
                    @error('name')
                        <p class="label text-error text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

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
                        autocomplete="new-password"
                    />
                    @error('password')
                        <p class="label text-error text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-neutral-400 mb-1.5" for="password_confirmation">
                        Confirmer le mot de passe
                    </label>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        class="wish-login__input"
                        placeholder="••••••••"
                        required
                        autocomplete="new-password"
                    />
                </div>

                <button class="wish-login__btn" type="submit">
                    Créer mon compte
                </button>
            </form>

            <div class="mt-6 text-center text-xs text-neutral-400">
                Déjà inscrit ?
                <a class="text-white underline hover:text-[#E50914] transition-colors" href="{{ route('login') }}">Se connecter</a>
            </div>
        </div>
    </section>
@endsection
