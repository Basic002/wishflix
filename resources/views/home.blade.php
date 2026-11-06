@extends('layouts.app')

@section('title', 'WishFlix — Accueil')

@section('styles')
    @vite(['resources/css/home.css'])
@endsection

@section('content')
    @php
        $featuredGame = $featuredGame ?? ($games->where('featured', true)->first() ?? $games->first());
    @endphp

    @if ($featuredGame)
        <!-- HERO BANNER STYLE NETFLIX -->
        <section class="wishflix-hero" aria-labelledby="hero-title">
            <figure class="wishflix-hero__backdrop">
                <img
                    src="https://via.assets.so/game.png?id=1&q=95&w=1600&h=900&fit=cover"
                    alt="Image de couverture de {{ $featuredGame->title }}"
                />
            </figure>
            
            <div class="wishflix-hero__veil" aria-hidden="true"></div>

            <div class="wishflix-hero__content">
                <div class="wishflix-hero__text">
                    <div class="wishflix-hero__badge-n">
                        <span class="wishflix-hero__n-logo">W</span>
                        <span>ORIGINAL WISHFLIX • N°1 DU TOP 10 AUJOURD'HUI</span>
                    </div>

                    <h1 id="hero-title" class="wishflix-hero__title">
                        {{ $featuredGame->title }}
                    </h1>

                    <div class="wishflix-hero__meta">
                        <span class="text-[#46d369] font-extrabold text-sm tracking-wide">
                            {{ min(99, intval($featuredGame->rating * 20)) }}% Recommandé
                        </span>
                        <span class="px-2 py-0.5 rounded text-xs font-bold border border-neutral-600 text-neutral-300">
                            {{ $featuredGame->release_year }}
                        </span>
                        <span class="px-2 py-0.5 rounded text-xs font-semibold bg-neutral-800/80 text-neutral-200">
                            {{ $featuredGame->playtime_hours }}h de jeu
                        </span>
                        @if ($featuredGame->category)
                            <span class="px-2.5 py-0.5 rounded text-xs font-bold bg-[#E50914]/20 border border-[#E50914]/50 text-[#ff4d58]">
                                {{ $featuredGame->category->name }}
                            </span>
                        @endif
                    </div>

                    <p class="wishflix-hero__description">
                        {{ $featuredGame->synopsis }}
                    </p>

                    <div class="wishflix-hero__actions">
                        <a class="wishflix-btn-play" href="{{ route('games.show', $featuredGame->id) }}">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z"/>
                            </svg>
                            <span>Voir la fiche</span>
                        </a>

                        <a class="wishflix-btn-info" href="{{ route('wishlist') }}">
                            <svg class="w-5 h-5 fill-none stroke-current" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            <span>Ajouter à ma liste</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- SECTION CATALOGUE -->
    <section class="wish-section" aria-labelledby="catalogue-title">
        <header class="wish-section__header">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h2 class="wish-section__title" id="catalogue-title">
                        Catalogue des Jeux
                    </h2>
                    <p class="wish-section__subtitle">
                        Explorez notre sélection de {{ $games->count() }} titres disponibles à tout moment
                    </p>
                </div>

                <!-- Stats style Netflix -->
                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-neutral-900/80 border border-neutral-800 text-xs">
                        <span class="w-2 h-2 rounded-full bg-[#46d369]"></span>
                        <span class="text-neutral-400">Catalogue :</span>
                        <span class="font-bold text-white">{{ $games->count() }} jeux</span>
                    </div>
                    <div class="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-neutral-900/80 border border-neutral-800 text-xs">
                        <span class="w-2 h-2 rounded-full bg-[#E50914]"></span>
                        <span class="text-neutral-400">Ma liste :</span>
                        <span class="font-bold text-white">3 jeux</span>
                    </div>
                </div>
            </div>

            <!-- Barre de filtres épurée -->
            <div class="wish-home__filter-bar">
                <div class="flex-1 min-w-[16rem]">
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-neutral-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </span>
                        <input
                            id="game-search"
                            type="search"
                            class="w-full pl-10 pr-4 py-2.5 bg-neutral-900 border border-neutral-700/80 rounded-md text-sm text-white placeholder-neutral-500 focus:outline-none focus:border-[#E50914] transition-colors"
                            placeholder="Rechercher un jeu, un univers, un personnage..."
                        />
                    </div>
                </div>

                <div class="flex items-center gap-3 flex-wrap">
                    <select id="game-category" class="bg-neutral-900 border border-neutral-700/80 text-sm text-neutral-200 rounded-md px-3 py-2.5 focus:outline-none focus:border-[#E50914]">
                        <option value="all">Toutes les catégories</option>
                        @if (isset($categories))
                            @foreach ($categories as $category)
                                <option value="{{ $category->name }}">{{ $category->name }} ({{ $category->games_count ?? $category->games()->count() }})</option>
                            @endforeach
                        @else
                            <option value="RPG">RPG</option>
                            <option value="Action">Action</option>
                            <option value="Aventure">Aventure</option>
                        @endif
                    </select>

                    <button class="px-4 py-2.5 rounded-md bg-neutral-800 hover:bg-neutral-700 text-xs font-semibold text-neutral-200 transition-colors border border-neutral-700/60">
                        Nouveautés
                    </button>
                </div>
            </div>
        </header>

        <!-- GRILLE DE CARTES STYLE NETFLIX -->
        <div class="wish-home__grid">
            @forelse ($games as $game)
                <article class="game-card group" aria-label="Jeu {{ $game->title }}">
                    <figure class="game-card__cover">
                        <img
                            src="{{ $game->cover_url }}"
                            alt="Affiche de {{ $game->title }}"
                            loading="lazy"
                        />
                        <div class="game-card__overlay"></div>

                        <!-- Badge note dorée style IMDb / Netflix -->
                        <div class="game-card__top-badge">
                            <span>★</span>
                            <span>{{ number_format($game->rating, 1) }}</span>
                        </div>
                    </figure>

                    <div class="game-card__body">
                        <div class="flex items-center justify-between gap-2">
                            <span class="game-card__match">
                                {{ min(99, intval($game->rating * 20)) }}% Recommandé
                            </span>
                            @if ($game->category)
                                <span class="text-[0.65rem] uppercase font-bold tracking-wider px-1.5 py-0.5 rounded bg-neutral-800 text-neutral-300">
                                    {{ $game->category->name }}
                                </span>
                            @endif
                        </div>

                        <h3 class="game-card__title group-hover:text-[#E50914] transition-colors">
                            {{ $game->title }}
                        </h3>

                        <div class="game-card__meta">
                            <span>{{ $game->release_year }}</span>
                            <span>•</span>
                            <span>{{ $game->playtime_hours }}h</span>
                        </div>

                        <p class="game-card__synopsis">
                            {{ $game->synopsis }}
                        </p>

                        <div class="game-card__actions">
                            <a
                                class="game-card__btn-detail"
                                href="{{ route('games.show', $game->id) }}"
                                aria-label="Voir les détails de {{ $game->title }}"
                            >
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                                    <path d="M8 5v14l11-7z"/>
                                </svg>
                                <span>Fiche</span>
                            </a>

                            <button class="game-card__btn-wishlist" title="Ajouter à ma wishlist" aria-label="Ajouter à la wishlist">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full py-16 text-center bg-neutral-900/40 rounded-xl border border-neutral-800">
                    <p class="text-lg text-neutral-400">Aucun jeu trouvé pour le moment.</p>
                </div>
            @endforelse
        </div>
    </section>
@endsection
