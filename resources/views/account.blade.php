@extends('layouts.app')

@section('title', 'WishFlix — Mon compte')

@section('styles')
    @vite(['resources/css/login.css', 'resources/css/account.css'])
@endsection

@section('content')
    <section class="wish-account" aria-labelledby="account-title">
        <header class="wish-account__header">
            <div class="wish-account__avatar" aria-hidden="true">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</div>
            <div>
                <h1 id="account-title">Mon compte</h1>
                <div class="wish-account__meta">
                    <span class="wish-account__chip">Membre depuis {{ $user->created_at->translatedFormat('F Y') }}</span>
                    <span class="wish-account__chip">{{ $wishlistCount }} {{ $wishlistCount > 1 ? 'jeux' : 'jeu' }} dans ma wishlist</span>
                    @if ($user->is_admin)
                        <span class="wish-account__chip wish-account__chip--admin">Administrateur</span>
                    @endif
                </div>
            </div>
        </header>

        <div class="wish-account__grid">
            <section class="wish-account__panel" aria-labelledby="profile-title">
                <h2 id="profile-title">Mes informations</h2>
                <p>Le nom affiché dans la barre de navigation et l'adresse e-mail de connexion.</p>

                <form class="wish-account__form" method="POST" action="{{ route('account.update') }}">
                    @csrf
                    @method('PATCH')

                <div>
                    <label class="wish-account__label" for="name">Nom</label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        class="wish-login__input"
                        value="{{ old('name', $user->name) }}"
                        placeholder="Votre pseudo"
                        autocomplete="name"
                        required
                    />
                    @if ($errors->has('name'))
                        <p class="wish-account__error">{{ $errors->first('name') }}</p>
                    @endif
                </div>

                <div>
                    <label class="wish-account__label" for="email">E-mail</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        class="wish-login__input"
                        value="{{ old('email', $user->email) }}"
                        placeholder="nom@exemple.com"
                        autocomplete="username"
                        required
                    />
                    @if ($errors->has('email'))
                        <p class="wish-account__error">{{ $errors->first('email') }}</p>
                    @endif
                </div>

                    <div class="wish-account__actions">
                        <button class="wish-account__btn" type="submit">Enregistrer</button>
                    </div>
                </form>
            </section>

            <section class="wish-account__panel" aria-labelledby="password-title">
                <h2 id="password-title">Mot de passe</h2>
                <p>Au moins 8 caractères.</p>

                <form class="wish-account__form" method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')

                <div>
                    <label class="wish-account__label" for="updatePassword_current_password">Mot de passe actuel</label>
                    <input
                        id="updatePassword_current_password"
                        name="current_password"
                        type="password"
                        class="wish-login__input"
                        placeholder="••••••••"
                        autocomplete="current-password"
                        required
                    />
                    @if ($errors->updatePassword->has('current_password'))
                        <p class="wish-account__error">{{ $errors->updatePassword->first('current_password') }}</p>
                    @endif
                </div>

                <div>
                    <label class="wish-account__label" for="updatePassword_password">Nouveau mot de passe</label>
                    <input
                        id="updatePassword_password"
                        name="password"
                        type="password"
                        class="wish-login__input"
                        placeholder="••••••••"
                        autocomplete="new-password"
                        required
                    />
                    @if ($errors->updatePassword->has('password'))
                        <p class="wish-account__error">{{ $errors->updatePassword->first('password') }}</p>
                    @endif
                </div>

                <div>
                    <label class="wish-account__label" for="updatePassword_password_confirmation">Confirmer le nouveau mot de passe</label>
                    <input
                        id="updatePassword_password_confirmation"
                        name="password_confirmation"
                        type="password"
                        class="wish-login__input"
                        placeholder="••••••••"
                        autocomplete="new-password"
                        required
                    />
                    @if ($errors->updatePassword->has('password_confirmation'))
                        <p class="wish-account__error">{{ $errors->updatePassword->first('password_confirmation') }}</p>
                    @endif
                </div>

                    <div class="wish-account__actions">
                        <button class="wish-account__btn" type="submit">Changer le mot de passe</button>
                    </div>
                </form>
            </section>

            <section class="wish-account__panel wish-account__panel--wide wish-account__panel--danger" aria-labelledby="delete-title">
                <h2 id="delete-title">Supprimer mon compte</h2>
                <p>Votre compte et votre wishlist seront définitivement supprimés.</p>

                <form method="POST" action="{{ route('account.destroy') }}" onsubmit="return confirm('Supprimer définitivement votre compte WishFlix ?')">
                    @csrf
                    @method('DELETE')

                    <div class="wish-account__danger-row">
                        <div>
                            <label class="wish-account__label" for="deleteAccount_password">Confirmez avec votre mot de passe</label>
                            <input
                                id="deleteAccount_password"
                                name="password"
                                type="password"
                                class="wish-login__input"
                                placeholder="••••••••"
                                autocomplete="current-password"
                                required
                            />
                            @if ($errors->deleteAccount->has('password'))
                                <p class="wish-account__error">{{ $errors->deleteAccount->first('password') }}</p>
                            @endif
                        </div>

                        <button class="wish-account__btn wish-account__btn--outline" type="submit">Supprimer mon compte</button>
                    </div>
                </form>
            </section>
        </div>
    </section>
@endsection
