@extends('layouts.app')

@section('title', 'WishFlix — Regardez vos jeux préférés')

@section('styles')
    @vite(['resources/css/home.css'])
@endsection

@section('content')
    @if ($featured)
    <!-- 0. AFFICHE NETFLIX "JEU À LA UNE" -->
    <section class="relative w-full overflow-hidden border-b border-neutral-800/80 bg-[#0a0a0a]" style="position: relative; width: 100%; overflow: hidden; min-height: 560px; padding-top: 6rem; padding-bottom: 3.5rem;" aria-label="Jeu à la une">
        <img
            src="{{ $featured->hero_backdrop }}"
            alt="Affiche de {{ $featured->title }}"
            style="position: absolute; top: 0; right: 0; bottom: 0; left: 0; width: 100%; height: 100%; object-fit: cover; object-position: center; z-index: 1;"
        />
        <div style="position: absolute; top: 0; right: 0; bottom: 0; left: 0; z-index: 2; background: linear-gradient(90deg, rgba(10,10,10,0.95) 0%, rgba(10,10,10,0.72) 45%, rgba(10,10,10,0.15) 100%);"></div>
        <div style="position: absolute; top: 0; right: 0; bottom: 0; left: 0; z-index: 2; background: linear-gradient(180deg, rgba(10,10,10,0.5) 0%, rgba(10,10,10,0) 35%, rgba(20,20,20,1) 100%);"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-8 flex flex-col justify-end" style="position: relative; z-index: 10; min-height: 430px;">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 mb-3 px-3 py-1 rounded-full bg-[#E50914]/20 border border-[#E50914]/50">
                    <span class="w-5 h-5 rounded-sm bg-[#E50914] text-white font-['Bebas_Neue'] text-sm flex items-center justify-center leading-none">W</span>
                    <span class="text-xs font-extrabold uppercase tracking-widest text-white">Jeu à la une</span>
                </div>

                <h1 class="text-4xl sm:text-6xl font-black text-white tracking-tight leading-none mb-4 drop-shadow-lg">
                    {{ $featured->title }}
                </h1>

                <div class="flex flex-wrap items-center gap-2.5 mb-4">
                    <span class="text-[#46d369] font-black text-sm">
                        {{ min(99, intval($featured->rating * 20)) }}% Recommandé
                    </span>
                    <span class="px-2.5 py-0.5 rounded text-xs font-bold border border-neutral-500 text-neutral-200">
                        {{ $featured->release_year }}
                    </span>
                    <span class="px-2.5 py-0.5 rounded text-xs font-semibold bg-neutral-900/80 text-neutral-200">
                        {{ $featured->playtime_hours }}h de jeu
                    </span>
                    @if ($featured->category)
                        <span class="px-2.5 py-0.5 rounded text-xs font-bold bg-[#E50914]/25 border border-[#E50914]/50 text-[#ff4d58]">
                            {{ $featured->category->name }}
                        </span>
                    @endif
                    <span class="text-xs text-[#f5c518] font-bold">
                        ★ {{ number_format($featured->rating, 1) }} / 5
                    </span>
                </div>

                <p class="text-sm sm:text-base text-neutral-200 leading-relaxed mb-6 line-clamp-3">
                    {{ $featured->synopsis }}
                </p>

                <div class="flex flex-wrap items-center gap-3">
                    <a class="wishflix-btn-play" href="{{ route('games.show', $featured->id) }}">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        <span>Voir la fiche</span>
                    </a>
                    @can('update', $featured)
                    <a class="wishflix-btn-info" href="{{ route('games.edit', $featured) }}">
                        <span>Modifier</span>
                    </a>
                    @endcan
                </div>
            </div>
        </div>
    </section>
    @endif

    @if ($featuredGames->isNotEmpty())
    <!-- 1. GRAND CARROUSEL 3D IMMERSIF (COVERFLOW 3D PERSPECTIVE) -->
    <section class="wishflix-3d-hero" id="hero-3d-carousel" aria-label="Sélection 3D des jeux tendance">
        <!-- Fond d'ambiance dynamique flouté réagissant au jeu actif -->
        <div class="wishflix-3d-hero__ambient" id="ambient-backdrop" style="background-image: url('{{ $featuredGames[0]->hero_backdrop }}');"></div>
        <div class="wishflix-3d-hero__vignette" aria-hidden="true"></div>

        <!-- Scène 3D avec perspective -->
        <div class="wishflix-3d-stage" id="stage-3d">
            <div class="wishflix-3d-track" id="track-3d">
                @foreach ($featuredGames as $index => $game)
                    <div class="wishflix-3d-card {{ $index === 0 ? 'active' : '' }}"
                         data-index="{{ $index }}"
                         data-id="{{ $game->id }}"
                         data-backdrop="{{ $game->hero_backdrop }}"
                         data-title="{{ $game->title }}"
                         data-rank="{{ $index + 1 }}"
                         data-rating="{{ number_format($game->rating, 1) }}"
                         data-match="{{ min(99, intval($game->rating * 20)) }}"
                         data-year="{{ $game->release_year }}"
                         data-hours="{{ $game->playtime_hours }}"
                         data-category="{{ $game->category->name ?? 'Jeu' }}"
                         data-platforms="{{ $game->platforms->pluck('name')->join(' • ') }}"
                         data-synopsis="{{ $game->synopsis }}"
                         data-url="{{ route('games.show', $game->id) }}"
                         role="button"
                         tabindex="0"
                         aria-label="{{ $game->title }}">
                         
                        <div class="wishflix-3d-card__inner">
                            <img
                                src="{{ $game->cover_url }}"
                                alt="Affiche 3D de {{ $game->title }}"
                                class="wishflix-3d-card__img"
                                loading="{{ $index < 3 ? 'eager' : 'lazy' }}"
                            />
                            <div class="wishflix-3d-card__shine"></div>
                            
                            <div class="wishflix-3d-card__badge">
                                ★ {{ number_format($game->rating, 1) }}
                            </div>
                            
                            <div class="wishflix-3d-card__rank">
                                #{{ $index + 1 }}
                            </div>

                            @if ($game->platforms && $game->platforms->isNotEmpty())
                                <div class="absolute bottom-2.5 right-2.5 flex items-center gap-1 z-10 flex-wrap justify-end max-w-[65%]" aria-label="Plateformes disponibles">
                                    @foreach ($game->platforms as $platform)
                                        <span class="px-1.5 py-0.5 rounded text-[0.62rem] font-bold bg-black/85 text-neutral-200 border border-white/15 shadow">
                                            {{ $platform->name }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Flèches de navigation 3D -->
            <button class="wishflix-3d-nav wishflix-3d-nav--prev" id="btn-3d-prev" aria-label="Jeu précédent">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                </svg>
            </button>

            <button class="wishflix-3d-nav wishflix-3d-nav--next" id="btn-3d-next" aria-label="Jeu suivant">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
            </button>
        </div>

        <!-- Panneau d'informations dynamiques synchronisé avec le jeu 3D actif -->
        <div class="wishflix-3d-info" id="info-3d">
            <div class="wishflix-3d-info__badge" id="info-rank">
                <span class="wishflix-3d-info__n">W</span>
                <span id="info-rank-text">ORIGINAL WISHFLIX • N°1 DU TOP AUJOURD'HUI</span>
            </div>

            <h1 class="wishflix-3d-info__title" id="info-title">
                {{ $featuredGames[0]->title }}
            </h1>

            <div class="wishflix-3d-info__meta" id="info-meta">
                <span class="text-[#46d369] font-black text-sm flex items-center gap-1" id="info-match">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                    <span id="info-match-val">{{ min(99, intval($featuredGames[0]->rating * 20)) }}% Recommandé</span>
                </span>
                <span class="px-2.5 py-0.5 rounded text-xs font-bold border border-neutral-600 text-neutral-300" id="info-year">
                    {{ $featuredGames[0]->release_year }}
                </span>
                <span class="px-2.5 py-0.5 rounded text-xs font-semibold bg-neutral-900/80 text-neutral-200" id="info-hours">
                    {{ $featuredGames[0]->playtime_hours }}h de jeu
                </span>
                <span class="px-2.5 py-0.5 rounded text-xs font-bold bg-[#E50914]/25 border border-[#E50914]/50 text-[#ff4d58]" id="info-cat">
                    {{ $featuredGames[0]->category->name ?? 'Action' }}
                </span>
                <span class="px-2.5 py-0.5 rounded text-xs font-semibold bg-neutral-900 border border-neutral-700 text-neutral-200 flex items-center gap-1.5" id="info-platforms">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#E50914]"></span>
                    <span id="info-platforms-text">{{ $featuredGames[0]->platforms->pluck('name')->join(' • ') }}</span>
                </span>
                <span class="text-xs text-[#f5c518] font-bold flex items-center gap-1" id="info-rating">
                    ★ {{ number_format($featuredGames[0]->rating, 1) }} / 5
                </span>
            </div>

            <p class="wishflix-3d-info__desc" id="info-desc">
                {{ $featuredGames[0]->synopsis }}
            </p>

            <div class="wishflix-3d-info__actions">
                <a class="wishflix-btn-play" id="info-link" href="{{ route('games.show', $featuredGames[0]->id) }}">
                    <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    <span>Voir la fiche du jeu</span>
                </a>

                @auth
                    {{-- Formulaire du jeu affiché : son action suit le carrousel (script plus bas) --}}
                    <form method="POST" action="{{ route('wishlist.store', $featuredGames[0]) }}" class="inline m-0" id="hero-wishlist-form">
                        @csrf
                        <button class="wishflix-btn-info" id="hero-wishlist-btn" type="submit">
                            <svg class="w-5 h-5 fill-none stroke-current" stroke-width="2.5" viewBox="0 0 24 24" id="hero-wishlist-icon">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            <span id="hero-wishlist-label">Ajouter à ma liste</span>
                        </button>
                    </form>
                @endauth
            </div>

            <!-- Indicateurs / Points de progression 3D -->
            <div class="wishflix-3d-dots" id="dots-3d">
                @foreach ($featuredGames as $index => $game)
                    <button class="wishflix-3d-dot {{ $index === 0 ? 'active' : '' }}" data-index="{{ $index }}" aria-label="Aller au jeu {{ $index + 1 }}"></button>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- 2. RANGÉE : MIEUX NOTÉS (PODIUM A1) -->
    <section class="wishflix-row" aria-labelledby="row-trending">
        <div class="wishflix-row__header">
            <h2 class="wishflix-row__title" id="row-trending">
                <span> Mieux notés (Podium Top 6)</span>
                <span class="wishflix-row__arrow">›</span>
            </h2>
            <div class="flex items-center gap-2">
                <button class="w-8 h-8 rounded-full bg-neutral-900 border border-neutral-800 text-neutral-300 hover:text-white flex items-center justify-center transition-colors" onclick="scrollRow('row-trending-slider', -400)" aria-label="Défiler vers la gauche">‹</button>
                <button class="w-8 h-8 rounded-full bg-neutral-900 border border-neutral-800 text-neutral-300 hover:text-white flex items-center justify-center transition-colors" onclick="scrollRow('row-trending-slider', 400)" aria-label="Défiler vers la droite">›</button>
            </div>
        </div>

        <div class="wishflix-row__slider" id="row-trending-slider">
            @foreach ($topRated as $game)
                @include('partials.game-card', ['game' => $game])
            @endforeach
        </div>
    </section>

    <!-- 3. RANGÉE : JEUX DE RÔLE (RPG) -->
    @if ($rpgGames->isNotEmpty())
        <section class="wishflix-row" aria-labelledby="row-rpg">
            <div class="wishflix-row__header">
                <h2 class="wishflix-row__title" id="row-rpg">
                    <span> Les Meilleurs Jeux de Rôle (RPG)</span>
                    <span class="wishflix-row__arrow">›</span>
                </h2>
                <div class="flex items-center gap-2">
                    <button class="w-8 h-8 rounded-full bg-neutral-900 border border-neutral-800 text-neutral-300 hover:text-white flex items-center justify-center transition-colors" onclick="scrollRow('row-rpg-slider', -400)" aria-label="Défiler vers la gauche">‹</button>
                    <button class="w-8 h-8 rounded-full bg-neutral-900 border border-neutral-800 text-neutral-300 hover:text-white flex items-center justify-center transition-colors" onclick="scrollRow('row-rpg-slider', 400)" aria-label="Défiler vers la droite">›</button>
                </div>
            </div>

            <div class="wishflix-row__slider" id="row-rpg-slider">
                @foreach ($rpgGames as $game)
                    @include('partials.game-card', ['game' => $game])
                @endforeach
            </div>
        </section>
    @endif

    <!-- 4. RANGÉE : ACTION & COMBATS -->
    @if ($actionGames->isNotEmpty())
        <section class="wishflix-row" aria-labelledby="row-action">
            <div class="wishflix-row__header">
                <h2 class="wishflix-row__title" id="row-action">
                    <span> Action Intense & Combats</span>
                    <span class="wishflix-row__arrow">›</span>
                </h2>
                <div class="flex items-center gap-2">
                    <button class="w-8 h-8 rounded-full bg-neutral-900 border border-neutral-800 text-neutral-300 hover:text-white flex items-center justify-center transition-colors" onclick="scrollRow('row-action-slider', -400)" aria-label="Défiler vers la gauche">‹</button>
                    <button class="w-8 h-8 rounded-full bg-neutral-900 border border-neutral-800 text-neutral-300 hover:text-white flex items-center justify-center transition-colors" onclick="scrollRow('row-action-slider', 400)" aria-label="Défiler vers la droite">›</button>
                </div>
            </div>

            <div class="wishflix-row__slider" id="row-action-slider">
                @foreach ($actionGames as $game)
                    @include('partials.game-card', ['game' => $game])
                @endforeach
            </div>
        </section>
    @endif

    <!-- BONUS US3 : PODIUM DES CATÉGORIES LES MIEUX NOTÉES -->
    @if (isset($topCategories) && $topCategories->isNotEmpty())
        <section class="wishflix-row mt-6 mb-8" aria-labelledby="row-top-categories">
            <div class="wishflix-row__header">
                <h2 class="wishflix-row__title" id="row-top-categories">
                    <span> Genres & Catégories les mieux notés (Moyenne)</span>
                </h2>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
                @foreach ($topCategories as $index => $cat)
                    <a href="{{ route('home', ['category' => $cat->id]) }}" class="group p-3.5 rounded-xl bg-neutral-900/90 border border-neutral-800 hover:border-[#E50914] transition-all hover:-translate-y-1 block shadow">
                        <div class="flex items-center justify-between text-xs text-neutral-400 mb-1">
                            <span class="font-bold text-neutral-500">#{{ $index + 1 }}</span>
                            <span class="text-[#f5c518] font-bold">★ {{ number_format($cat->games_avg_rating ?? 0, 1) }}</span>
                        </div>
                        <div class="font-bold text-white group-hover:text-[#E50914] transition-colors truncate text-sm">
                            {{ $cat->name }}
                        </div>
                        <div class="text-[0.72rem] text-neutral-500 mt-1">
                            {{ $cat->games_count }} jeux
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <!-- 5. SECTION CATALOGUE COMPLET AVEC RECHERCHE, FILTRE PAR CATÉGORIE ET PAGINATION (A2, A5, A6, US1, US2) -->
    <section class="wish-section" id="catalogue-section" aria-labelledby="catalogue-title">
        <header class="wish-section__header mb-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-5">
                <div>
                    <h2 class="wish-section__title text-2xl font-black text-white" id="catalogue-title">
                        Tout le Catalogue
                    </h2>
                    <p class="wish-section__subtitle text-neutral-400 text-sm mt-1">
                        Explorez nos {{ $games->total() }} jeux vidéo disponibles
                    </p>
                </div>

                <!-- Pills de catégories avec liens directs (A2 / A5) -->
                <div class="flex items-center gap-2 flex-wrap" id="category-pills">
                    <a href="{{ route('home', array_filter(['search' => request('search')])) }}"
                       class="cat-pill px-3.5 py-1.5 rounded-full text-xs font-semibold transition-all {{ !request('category') ? 'active bg-[#E50914] text-white shadow-md' : 'bg-neutral-900 border border-neutral-800 text-neutral-300 hover:text-white hover:border-neutral-700' }}">
                        Tous ({{ $games->total() }})
                    </a>
                    @foreach ($categories as $cat)
                        <a href="{{ route('home', array_filter(['category' => $cat->id, 'search' => request('search')])) }}"
                           class="cat-pill px-3.5 py-1.5 rounded-full text-xs font-semibold transition-all {{ request('category') == $cat->id ? 'active bg-[#E50914] text-white shadow-md' : 'bg-neutral-900 border border-neutral-800 text-neutral-300 hover:text-white hover:border-neutral-700' }}">
                            {{ $cat->name }} ({{ $cat->games_count }})
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Formulaire de filtrage et recherche GET (A2, A5, US1, US2) -->
            <form method="GET" action="{{ route('home') }}" class="wish-filter-form">
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    <!-- Champ de recherche par titre (US1) -->
                    <div class="relative flex-1">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-neutral-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </span>
                        <input
                            type="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Rechercher par titre (ex: Witcher, Cyberpunk, Elden...)"
                            class="w-full pl-10 pr-4 py-2.5 bg-neutral-900/90 border border-neutral-700 rounded-lg text-sm text-white placeholder-neutral-500 focus:outline-none focus:border-[#E50914] transition-colors"
                        />
                    </div>

                    <!-- Sélecteur de catégorie (A2, A5) -->
                    <select
                        name="category"
                        class="px-4 py-2.5 bg-neutral-900 border border-neutral-700 rounded-lg text-sm text-white focus:outline-none focus:border-[#E50914] transition-colors cursor-pointer"
                        aria-label="Filtrer par catégorie"
                    >
                        <option value="">Toutes les catégories ({{ $games->total() }})</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                                {{ $category->name }} ({{ $category->games_count }})
                            </option>
                        @endforeach
                    </select>

                    <!-- Bouton Filtrer -->
                    <button
                        type="submit"
                        class="px-5 py-2.5 bg-[#E50914] hover:bg-[#b80710] text-white font-semibold rounded-lg text-sm transition-colors shadow flex items-center justify-center gap-2"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        <span>Filtrer</span>
                    </button>

                    <!-- Lien Réinitialiser (US2) -->
                    @if (request()->hasAny(['search', 'category']))
                        <a
                            href="{{ route('home') }}"
                            class="px-4 py-2.5 bg-neutral-800 hover:bg-neutral-700 text-neutral-300 hover:text-white font-medium rounded-lg text-sm transition-colors flex items-center justify-center gap-1.5"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            <span>Réinitialiser</span>
                        </a>
                    @endif
                </div>
            </form>
        </header>

        <!-- Grille complète des jeux -->
        <div class="wish-home__grid" id="catalogue-grid">
            @forelse ($games as $game)
                <div class="catalog-item">
                    @include('partials.game-card', ['game' => $game])
                </div>
            @empty
                <div class="col-span-full py-16 text-center bg-neutral-900/40 rounded-xl border border-neutral-800">
                    <p class="text-lg text-neutral-300 font-semibold mb-2">Aucun jeu ne correspond à vos critères.</p>
                    @if (request()->hasAny(['search', 'category']))
                        <p class="text-sm text-neutral-500 mb-4">Essayez de modifier votre recherche ou de réinitialiser les filtres.</p>
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-1 px-4 py-2 bg-[#E50914] text-white rounded-lg text-sm font-semibold hover:bg-[#b80710] transition-colors">
                            Voir tous les jeux
                        </a>
                    @endif
                </div>
            @endforelse
        </div>

        <!-- Pagination du catalogue (A6) -->
        <div class="mt-8 flex justify-center wish-pagination">
            {{ $games->links() }}
        </div>
    </section>

    <!-- SCRIPTS POUR L'EXPÉRIENCE 3D & INTERACTIVITÉ -->
    <script>
        // US2 : identifiants de la wishlist de l'utilisateur connecté (fournis par le contrôleur, une seule requête)
        const wishlistIds = @json($wishlistIds);

        // 1. MOTEUR DU CARROUSEL 3D (COVERFLOW PERSPECTIVE)
        (function() {
            const cards = Array.from(document.querySelectorAll('.wishflix-3d-card'));
            const dots = Array.from(document.querySelectorAll('.wishflix-3d-dot'));
            const prevBtn = document.getElementById('btn-3d-prev');
            const nextBtn = document.getElementById('btn-3d-next');
            const container = document.getElementById('hero-3d-carousel');
            const ambient = document.getElementById('ambient-backdrop');

            // Éléments du panneau d'information
            const infoRankText = document.getElementById('info-rank-text');
            const infoTitle = document.getElementById('info-title');
            const infoMatchVal = document.getElementById('info-match-val');
            const infoYear = document.getElementById('info-year');
            const infoHours = document.getElementById('info-hours');
            const infoCat = document.getElementById('info-cat');
            const infoRating = document.getElementById('info-rating');
            const infoDesc = document.getElementById('info-desc');
            const infoLink = document.getElementById('info-link');

            if (!cards.length) return;

            let activeIndex = 0;
            let autoTimer = null;
            let ambientTimer = null;
            const count = cards.length;
            let isTransitioning = false;
            let transitionTimeout = null;

            function getTransformForDiff(diff, isMobile, spacing, zStep) {
                if (diff === 0) {
                    return `translate3d(0px, 0px, ${isMobile ? 80 : 160}px) rotateY(0deg) scale(1.06)`;
                } else if (Math.abs(diff) === 1) {
                    const dir = diff > 0 ? 1 : -1;
                    const angle = dir * (isMobile ? -28 : -35);
                    const posX = dir * spacing;
                    return `translate3d(${posX}px, 0px, 0px) rotateY(${angle}deg) scale(0.88)`;
                } else if (Math.abs(diff) === 2) {
                    const dir = diff > 0 ? 1 : -1;
                    const angle = dir * (isMobile ? -38 : -46);
                    const posX = dir * (spacing * 1.72);
                    return `translate3d(${posX}px, 0px, ${zStep}px) rotateY(${angle}deg) scale(0.74)`;
                } else {
                    const dir = diff > 0 ? 1 : -1;
                    const posX = dir * (spacing * 2.3);
                    return `translate3d(${posX}px, 0px, ${zStep * 1.8}px) rotateY(${dir * -55}deg) scale(0.55)`;
                }
            }

            function update3DLayout() {
                const isMobile = window.innerWidth <= 640;
                const spacing = isMobile ? 140 : 255;
                const zStep = isMobile ? -80 : -140;

                cards.forEach((card, idx) => {
                    // Calcul de la distance relative avec enveloppement modulo (-floor(count/2) .. +floor(count/2))
                    let diff = idx - activeIndex;
                    while (diff > count / 2) diff -= count;
                    while (diff < -count / 2) diff += count;

                    const prevDiff = card._diff;

                    // Élimination radicale des cartes qui volent à travers l'écran lors du wrap-around :
                    // On téléporte silencieusement la carte hors champ à opacité 0 sans transition
                    if (prevDiff !== undefined && ((prevDiff <= -2 && diff >= 2) || (prevDiff >= 2 && diff <= -2) || Math.abs(diff - prevDiff) > 2)) {
                        card.style.transition = 'none';
                        const entryDiff = diff > 0 ? 3 : -3;
                        card.style.transform = getTransformForDiff(entryDiff, isMobile, spacing, zStep);
                        card.style.opacity = '0';
                        void card.offsetWidth; // Force la validation du layout synchrone
                        card.style.transition = '';
                    }

                    card._diff = diff;
                    card.classList.remove('active');

                    if (diff === 0) {
                        // Carte active au premier plan avec élévation Z fluide sans filtre lourd
                        card.classList.add('active');
                        card.style.transform = getTransformForDiff(0, isMobile, spacing, zStep);
                        card.style.opacity = '1';
                        card.style.zIndex = '10';
                        card.style.pointerEvents = 'auto';

                        // Synchronisation des informations
                        const title = card.getAttribute('data-title');
                        const rank = card.getAttribute('data-rank');
                        const rating = card.getAttribute('data-rating');
                        const match = card.getAttribute('data-match');
                        const year = card.getAttribute('data-year');
                        const hours = card.getAttribute('data-hours');
                        const cat = card.getAttribute('data-category');
                        const platforms = card.getAttribute('data-platforms');
                        const desc = card.getAttribute('data-synopsis');
                        const url = card.getAttribute('data-url');
                        const backdrop = card.getAttribute('data-backdrop');

                        if (infoTitle) infoTitle.textContent = title;
                        if (infoRankText) infoRankText.textContent = `ORIGINAL WISHFLIX • N°${rank} DU TOP AUJOURD'HUI`;
                        if (infoMatchVal) infoMatchVal.textContent = `${match}% Recommandé`;
                        if (infoYear) infoYear.textContent = year;
                        if (infoHours) infoHours.textContent = `${hours}h de jeu`;
                        if (infoCat) infoCat.textContent = cat;
                        const infoPlatformsText = document.getElementById('info-platforms-text');
                        if (infoPlatformsText && platforms) infoPlatformsText.textContent = platforms;
                        if (infoRating) infoRating.textContent = `★ ${rating} / 5`;
                        if (infoDesc) infoDesc.textContent = desc;
                        if (infoLink) infoLink.setAttribute('href', url);

                        // Décalage du décodage du fond d'ambiance pour ne pas saturer le thread GPU au début du slide
                        clearTimeout(ambientTimer);
                        ambientTimer = setTimeout(() => {
                            if (ambient && backdrop) {
                                ambient.style.backgroundImage = `url('${backdrop}')`;
                            }
                        }, 180);

                        // Mise à jour du bouton wishlist héro (formulaire POST vers le jeu affiché)
                        const heroForm = document.getElementById('hero-wishlist-form');
                        const gameId = card.getAttribute('data-id');
                        if (heroForm && gameId) {
                            heroForm.setAttribute('action', `{{ url('/wishlist') }}/${gameId}`);
                            updateHeroWishlistBtn(wishlistIds.includes(Number(gameId)));
                        }
                    } else {
                        const nonActiveInner = card.querySelector('.wishflix-3d-card__inner');
                        if (nonActiveInner && nonActiveInner.style.transform) {
                            nonActiveInner.style.transform = '';
                        }

                        card.style.transform = getTransformForDiff(diff, isMobile, spacing, zStep);

                        if (Math.abs(diff) === 1) {
                            card.style.opacity = '0.78';
                            card.style.zIndex = '8';
                            card.style.pointerEvents = 'auto';
                        } else if (Math.abs(diff) === 2) {
                            card.style.opacity = '0.42';
                            card.style.zIndex = '6';
                            card.style.pointerEvents = 'auto';
                        } else {
                            card.style.opacity = '0';
                            card.style.zIndex = '1';
                            card.style.pointerEvents = 'none';
                        }
                    }
                });

                // Indicateurs dots
                dots.forEach((dot, dIdx) => {
                    dot.classList.toggle('active', dIdx === activeIndex);
                });
            }

            // Variables de tilt découplées pour 60fps sans saccade
            let currentTiltX = 0;
            let currentTiltY = 0;
            let targetTiltX = 0;
            let targetTiltY = 0;
            let isHoveringActive = false;
            let tiltRafId = null;
            const MAX_TILT_X = 11;  // Limite verticale : 11 degrés max
            const MAX_TILT_Y = 16;  // Limite horizontale : 16 degrés max

            // Préchargement immédiat des affiches de fond pour un défilement 100% instantané
            cards.forEach(card => {
                const backdrop = card.getAttribute('data-backdrop');
                if (backdrop) {
                    const preloadImg = new Image();
                    preloadImg.src = backdrop;
                }
            });

            function goTo(index) {
                if (isTransitioning) return;
                isTransitioning = true;

                // Réinitialisation douce de l'inclinaison sur la carte active sortante
                const currentActiveInner = document.querySelector('.wishflix-3d-card.active .wishflix-3d-card__inner');
                if (currentActiveInner) {
                    currentActiveInner.style.transition = 'transform 0.25s ease';
                    currentActiveInner.style.transform = 'rotateX(0deg) rotateY(0deg)';
                }
                const currentShine = document.querySelector('.wishflix-3d-card.active .wishflix-3d-card__shine');
                if (currentShine) currentShine.style.opacity = '0';

                activeIndex = (index + count) % count;
                currentTiltX = 0;
                currentTiltY = 0;
                targetTiltX = 0;
                targetTiltY = 0;
                isHoveringActive = false;
                if (tiltRafId) {
                    cancelAnimationFrame(tiltRafId);
                    tiltRafId = null;
                }

                update3DLayout();

                if (transitionTimeout) clearTimeout(transitionTimeout);
                transitionTimeout = setTimeout(() => {
                    isTransitioning = false;
                    // Déverrouillage de la transition sur le conteneur intérieur pour un tilt instantané
                    const newActiveInner = document.querySelector('.wishflix-3d-card.active .wishflix-3d-card__inner');
                    if (newActiveInner) newActiveInner.style.transition = '';
                }, 300);
            }

            function next() {
                goTo(activeIndex + 1);
            }

            function prev() {
                goTo(activeIndex - 1);
            }

            // Clic sur une carte pour la placer au centre
            cards.forEach(card => {
                card.addEventListener('click', function() {
                    const idx = parseInt(this.getAttribute('data-index'), 10);
                    if (idx === activeIndex) {
                        // Si déjà active, redirection vers la fiche
                        const url = this.getAttribute('data-url');
                        if (url) window.location.href = url;
                    } else {
                        goTo(idx);
                    }
                });
            });

            // Boutons de navigation
            nextBtn?.addEventListener('click', () => { next(); resetAuto(); });
            prevBtn?.addEventListener('click', () => { prev(); resetAuto(); });

            // Points de navigation
            dots.forEach(dot => {
                dot.addEventListener('click', function() {
                    const idx = parseInt(this.getAttribute('data-index'), 10);
                    goTo(idx);
                    resetAuto();
                });
            });

            // Navigation au clavier (flèches gauche / droite)
            window.addEventListener('keydown', (e) => {
                if (['INPUT', 'TEXTAREA'].includes(document.activeElement.tagName)) return;
                if (e.key === 'ArrowLeft') { prev(); resetAuto(); }
                if (e.key === 'ArrowRight') { next(); resetAuto(); }
            });

            // Animation d'inclinaison 3D holographique ultra-fluide sur l'élément intérieur (ne perturbe pas le carrousel)
            function renderTiltStep() {
                currentTiltX += (targetTiltX - currentTiltX) * 0.28;
                currentTiltY += (targetTiltY - currentTiltY) * 0.28;

                const activeInner = document.querySelector('.wishflix-3d-card.active .wishflix-3d-card__inner');
                if (activeInner) {
                    const finalX = Math.max(-MAX_TILT_X, Math.min(MAX_TILT_X, currentTiltX));
                    const finalY = Math.max(-MAX_TILT_Y, Math.min(MAX_TILT_Y, currentTiltY));

                    activeInner.style.transform = `rotateX(${finalX.toFixed(2)}deg) rotateY(${finalY.toFixed(2)}deg)`;

                    const shine = activeInner.querySelector('.wishflix-3d-card__shine');
                    if (shine) {
                        if (isHoveringActive) {
                            const pctX = 50 + (finalY / MAX_TILT_Y) * 35;
                            const pctY = 50 - (finalX / MAX_TILT_X) * 35;
                            shine.style.opacity = '1';
                            shine.style.background = `radial-gradient(circle at ${pctX}% ${pctY}%, rgba(255,255,255,0.22) 0%, transparent 65%)`;
                        } else {
                            shine.style.opacity = '0';
                        }
                    }
                }

                // Arrêt automatique de la boucle dès stabilisation
                const diff = Math.abs(currentTiltX - targetTiltX) + Math.abs(currentTiltY - targetTiltY);
                if (diff > 0.04 || isHoveringActive) {
                    tiltRafId = requestAnimationFrame(renderTiltStep);
                } else {
                    currentTiltX = targetTiltX;
                    currentTiltY = targetTiltY;
                    tiltRafId = null;
                }
            }

            function wakeUpTilt() {
                if (!tiltRafId) {
                    tiltRafId = requestAnimationFrame(renderTiltStep);
                }
            }

            const stage = document.getElementById('stage-3d');
            stage?.addEventListener('pointermove', (e) => {
                if (isTransitioning) return;
                const activeCard = document.querySelector('.wishflix-3d-card.active');
                if (!activeCard) return;

                const rect = activeCard.getBoundingClientRect();
                const cardCenterX = rect.left + rect.width / 2;
                const cardCenterY = rect.top + rect.height / 2;

                const distX = e.clientX - cardCenterX;
                const distY = e.clientY - cardCenterY;

                const inZoneX = Math.abs(distX) <= rect.width * 1.5;
                const inZoneY = Math.abs(distY) <= rect.height * 1.3;

                if (inZoneX && inZoneY) {
                    isHoveringActive = true;
                    const ratioX = Math.max(-1, Math.min(1, distX / (rect.width * 0.85)));
                    const ratioY = Math.max(-1, Math.min(1, distY / (rect.height * 0.85)));

                    targetTiltX = -ratioY * MAX_TILT_X;
                    targetTiltY = ratioX * MAX_TILT_Y;
                    wakeUpTilt();
                } else if (isHoveringActive) {
                    isHoveringActive = false;
                    targetTiltX = 0;
                    targetTiltY = 0;
                    wakeUpTilt();
                }
            }, { passive: true });

            stage?.addEventListener('pointerleave', () => {
                if (isHoveringActive || targetTiltX !== 0 || targetTiltY !== 0) {
                    isHoveringActive = false;
                    targetTiltX = 0;
                    targetTiltY = 0;
                    wakeUpTilt();
                }
            }, { passive: true });

            // Défilement automatique avec pause au survol
            function startAuto() {
                if (autoTimer) clearInterval(autoTimer);
                autoTimer = setInterval(next, 5000);
            }

            function stopAuto() {
                if (autoTimer) {
                    clearInterval(autoTimer);
                    autoTimer = null;
                }
            }

            function resetAuto() {
                stopAuto();
                startAuto();
            }

            container?.addEventListener('mouseenter', stopAuto);
            container?.addEventListener('mouseleave', startAuto);

            window.addEventListener('resize', update3DLayout);

            // Initialisation
            update3DLayout();
            startAuto();
        })();

        // 2. SCROLL HORIZONTAL DES RANGÉES
        function scrollRow(sliderId, distance) {
            const slider = document.getElementById(sliderId);
            if (slider) {
                slider.scrollBy({ left: distance, behavior: 'smooth' });
            }
        }

        // 3. BOUTON WISHLIST DU HERO : déjà dans la wishlist -> désactivé, sinon formulaire d'ajout
        function updateHeroWishlistBtn(isWished) {
            const label = document.getElementById('hero-wishlist-label');
            const icon = document.getElementById('hero-wishlist-icon');
            const btn = document.getElementById('hero-wishlist-btn');
            if (!btn) return;
            btn.disabled = isWished;
            if (isWished) {
                btn.classList.add('bg-red-950/80', 'border-[#E50914]', 'text-red-200');
                if (label) label.textContent = 'Dans ma wishlist';
                if (icon) {
                    icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />';
                }
            } else {
                btn.classList.remove('bg-red-950/80', 'border-[#E50914]', 'text-red-200');
                if (label) label.textContent = 'Ajouter à ma liste';
                if (icon) {
                    icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />';
                }
            }
        }

        // 4. ARRIVÉE DIRECTE SUR LE CATALOGUE QUAND UN FILTRE, UNE RECHERCHE OU UNE PAGE EST DEMANDÉ
        //    (y compris un retour à la page 1). Saut immédiat (behavior: 'instant') : sans lui,
        //    le scroll-behavior: smooth du html ferait repartir l'animation depuis le haut.
        @if (request()->filled('search') || request()->filled('category') || request()->filled('page'))
            (function() {
                const catalogue = document.getElementById('catalogue-section');
                if (!catalogue) return;

                const jump = () => catalogue.scrollIntoView({ behavior: 'instant', block: 'start' });
                jump();

                // Les images au-dessus du catalogue peuvent encore changer la hauteur de la page :
                // on se recale une fois tout chargé, sauf si l'utilisateur a déjà fait défiler.
                let userScrolled = false;
                ['wheel', 'touchstart', 'keydown'].forEach(evt =>
                    window.addEventListener(evt, () => { userScrolled = true; }, { once: true, passive: true })
                );
                window.addEventListener('load', () => { if (!userScrolled) jump(); });
            })();
        @else
            // Au chargement normal de l'accueil, s'assurer de rester tout en haut sur le carrousel 3D
            if (window.location.hash) {
                history.replaceState(null, document.title, window.location.pathname + window.location.search);
            }
            window.scrollTo(0, 0);
        @endif
    </script>
@endsection
