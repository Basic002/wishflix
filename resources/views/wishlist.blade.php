@extends('layouts.app')

@section('title', 'WishFlix — Ma Wishlist')

@section('styles')
    @vite(['resources/css/wishlist.css'])
@endsection

@section('content')
    <section class="wish-wishlist">
        <header class="wish-wishlist__header flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <h1>Ma Wishlist</h1>
                <p>Vos jeux favoris sauvegardés pour vos prochaines sessions gaming</p>
            </div>
            <div class="px-3.5 py-1.5 rounded-full bg-neutral-900 border border-neutral-700/80 text-xs font-semibold text-neutral-300">
                3 jeux dans votre liste
            </div>
        </header>

        <div class="wish-wishlist__grid">
            <!-- Jeu 1 -->
            <article class="game-card group" aria-label="Jeu Elden Ring">
                <figure class="game-card__cover">
                    <img
                        src="https://via.assets.so/game.png?id=2&q=95&w=300&h=450&fit=cover"
                        alt="Affiche de Elden Ring"
                        loading="lazy"
                    />
                    <div class="game-card__overlay"></div>
                    <div class="game-card__top-badge">
                        <span>★</span>
                        <span>4.9</span>
                    </div>
                </figure>

                <div class="game-card__body">
                    <div class="flex items-center justify-between gap-2">
                        <span class="game-card__match">98% Recommandé</span>
                        <span class="text-[0.65rem] uppercase font-bold tracking-wider px-1.5 py-0.5 rounded bg-neutral-800 text-neutral-300">
                            Action
                        </span>
                    </div>

                    <h3 class="game-card__title group-hover:text-[#E50914] transition-colors">
                        Elden Ring
                    </h3>

                    <div class="game-card__meta">
                        <span>2022</span>
                        <span>•</span>
                        <span>85h</span>
                    </div>

                    <p class="game-card__synopsis">
                        Un RPG d'action en monde ouvert développé par FromSoftware et George R.R. Martin.
                    </p>

                    <div class="game-card__actions">
                        <a class="game-card__btn-detail" href="{{ route('home') }}">
                            <span>Détails</span>
                        </a>
                        <button class="px-2.5 py-1 text-xs font-semibold rounded bg-neutral-800 text-neutral-300 hover:bg-[#E50914] hover:text-white transition-colors" title="Retirer de ma liste">
                            ✕ Retirer
                        </button>
                    </div>
                </div>
            </article>

            <!-- Jeu 2 -->
            <article class="game-card group" aria-label="Jeu Red Dead Redemption 2">
                <figure class="game-card__cover">
                    <img
                        src="https://via.assets.so/game.png?id=4&q=95&w=300&h=450&fit=cover"
                        alt="Affiche de Red Dead Redemption 2"
                        loading="lazy"
                    />
                    <div class="game-card__overlay"></div>
                    <div class="game-card__top-badge">
                        <span>★</span>
                        <span>4.7</span>
                    </div>
                </figure>

                <div class="game-card__body">
                    <div class="flex items-center justify-between gap-2">
                        <span class="game-card__match">95% Recommandé</span>
                        <span class="text-[0.65rem] uppercase font-bold tracking-wider px-1.5 py-0.5 rounded bg-neutral-800 text-neutral-300">
                            Aventure
                        </span>
                    </div>

                    <h3 class="game-card__title group-hover:text-[#E50914] transition-colors">
                        Red Dead Redemption 2
                    </h3>

                    <div class="game-card__meta">
                        <span>2018</span>
                        <span>•</span>
                        <span>90h</span>
                    </div>

                    <p class="game-card__synopsis">
                        L'épopée de hors-la-loi Arthur Morgan et de la bande de Dutch van der Linde.
                    </p>

                    <div class="game-card__actions">
                        <a class="game-card__btn-detail" href="{{ route('home') }}">
                            <span>Détails</span>
                        </a>
                        <button class="px-2.5 py-1 text-xs font-semibold rounded bg-neutral-800 text-neutral-300 hover:bg-[#E50914] hover:text-white transition-colors" title="Retirer de ma liste">
                            ✕ Retirer
                        </button>
                    </div>
                </div>
            </article>

            <!-- Jeu 3 -->
            <article class="game-card group" aria-label="Jeu The Witcher 3">
                <figure class="game-card__cover">
                    <img
                        src="https://via.assets.so/game.png?id=1&q=95&w=300&h=450&fit=cover"
                        alt="Affiche de The Witcher 3"
                        loading="lazy"
                    />
                    <div class="game-card__overlay"></div>
                    <div class="game-card__top-badge">
                        <span>★</span>
                        <span>4.8</span>
                    </div>
                </figure>

                <div class="game-card__body">
                    <div class="flex items-center justify-between gap-2">
                        <span class="game-card__match">97% Recommandé</span>
                        <span class="text-[0.65rem] uppercase font-bold tracking-wider px-1.5 py-0.5 rounded bg-neutral-800 text-neutral-300">
                            RPG
                        </span>
                    </div>

                    <h3 class="game-card__title group-hover:text-[#E50914] transition-colors">
                        The Witcher 3
                    </h3>

                    <div class="game-card__meta">
                        <span>2015</span>
                        <span>•</span>
                        <span>100h</span>
                    </div>

                    <p class="game-card__synopsis">
                        Incarnez Geralt de Riv dans un univers médiéval fantastique sombre et impitoyable.
                    </p>

                    <div class="game-card__actions">
                        <a class="game-card__btn-detail" href="{{ route('home') }}">
                            <span>Détails</span>
                        </a>
                        <button class="px-2.5 py-1 text-xs font-semibold rounded bg-neutral-800 text-neutral-300 hover:bg-[#E50914] hover:text-white transition-colors" title="Retirer de ma liste">
                            ✕ Retirer
                        </button>
                    </div>
                </div>
            </article>
        </div>
    </section>
@endsection
