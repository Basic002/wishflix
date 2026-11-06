@extends('layouts.app')

@section('title', 'WishFlix — Regardez vos jeux préférés')

@section('styles')
    @vite(['resources/css/home.css'])
@endsection

@section('content')
    <!-- 1. GRAND CARROUSEL HERO INTERACTIF STYLE NETFLIX -->
    <section class="wishflix-hero-carousel" id="hero-carousel" aria-label="Jeux à la une">
        <div class="wishflix-carousel__track">
            @foreach ($featuredGames as $index => $game)
                <div class="wishflix-carousel__slide {{ $index === 0 ? 'active' : '' }}" data-slide="{{ $index }}">
                    <figure class="wishflix-carousel__backdrop">
                        <img
                            src="{{ $game->hero_backdrop }}"
                            alt="Bannière de {{ $game->title }}"
                            loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                        />
                    </figure>

                    <div class="wishflix-carousel__veil" aria-hidden="true"></div>

                    <div class="wishflix-carousel__content">
                        <div class="wishflix-carousel__badge">
                            <span class="wishflix-carousel__n">W</span>
                            <span>ORIGINAL WISHFLIX • N°{{ $index + 1 }} DU TOP 10 AUJOURD'HUI</span>
                        </div>

                        <h1 class="wishflix-carousel__title">
                            {{ $game->title }}
                        </h1>

                        <div class="wishflix-carousel__meta">
                            <span class="text-[#46d369] font-extrabold text-sm tracking-wide flex items-center gap-1">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                                {{ min(99, intval($game->rating * 20)) }}% Recommandé
                            </span>
                            <span class="px-2.5 py-0.5 rounded text-xs font-bold border border-neutral-600 text-neutral-300">
                                {{ $game->release_year }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded text-xs font-semibold bg-neutral-900/80 text-neutral-200">
                                {{ $game->playtime_hours }}h de jeu
                            </span>
                            @if ($game->category)
                                <span class="px-2.5 py-0.5 rounded text-xs font-bold bg-[#E50914]/25 border border-[#E50914]/50 text-[#ff4d58]">
                                    {{ $game->category->name }}
                                </span>
                            @endif
                            <span class="text-xs text-[#f5c518] font-bold flex items-center gap-1">
                                ★ {{ number_format($game->rating, 1) }} / 5
                            </span>
                        </div>

                        <p class="wishflix-carousel__desc">
                            {{ $game->synopsis }}
                        </p>

                        <div class="wishflix-carousel__actions">
                            <a class="wishflix-btn-play" href="{{ route('games.show', $game->id) }}">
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
            @endforeach
        </div>

        <!-- Flèches de contrôle -->
        <button class="wishflix-carousel__btn wishflix-carousel__btn--prev" id="carousel-prev" aria-label="Jeu précédent">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
            </svg>
        </button>

        <button class="wishflix-carousel__btn wishflix-carousel__btn--next" id="carousel-next" aria-label="Jeu suivant">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
            </svg>
        </button>

        <!-- Indicateurs / Barres de progression -->
        <div class="wishflix-carousel__dots" id="carousel-dots">
            @foreach ($featuredGames as $index => $game)
                <button class="wishflix-carousel__dot {{ $index === 0 ? 'active' : '' }}" data-index="{{ $index }}" aria-label="Aller au jeu {{ $index + 1 }}"></button>
            @endforeach
        </div>
    </section>

    <!-- 2. RANGÉE : TENDANCES ACTUELLES -->
    <section class="wishflix-row" aria-labelledby="row-trending">
        <div class="wishflix-row__header">
            <h2 class="wishflix-row__title" id="row-trending">
                <span>🔥 Tendances Actuelles</span>
                <span class="wishflix-row__arrow">›</span>
            </h2>
            <div class="flex items-center gap-2">
                <button class="w-8 h-8 rounded-full bg-neutral-900 border border-neutral-800 text-neutral-300 hover:text-white flex items-center justify-center transition-colors" onclick="scrollRow('row-trending-slider', -400)">‹</button>
                <button class="w-8 h-8 rounded-full bg-neutral-900 border border-neutral-800 text-neutral-300 hover:text-white flex items-center justify-center transition-colors" onclick="scrollRow('row-trending-slider', 400)">›</button>
            </div>
        </div>

        <div class="wishflix-row__slider" id="row-trending-slider">
            @foreach ($topRatedGames as $game)
                @include('partials.game-card', ['game' => $game])
            @endforeach
        </div>
    </section>

    <!-- 3. RANGÉE : JEUX DE RÔLE (RPG) -->
    @if ($rpgGames->isNotEmpty())
        <section class="wishflix-row" aria-labelledby="row-rpg">
            <div class="wishflix-row__header">
                <h2 class="wishflix-row__title" id="row-rpg">
                    <span>⚔️ Les Meilleurs Jeux de Rôle (RPG)</span>
                    <span class="wishflix-row__arrow">›</span>
                </h2>
                <div class="flex items-center gap-2">
                    <button class="w-8 h-8 rounded-full bg-neutral-900 border border-neutral-800 text-neutral-300 hover:text-white flex items-center justify-center transition-colors" onclick="scrollRow('row-rpg-slider', -400)">‹</button>
                    <button class="w-8 h-8 rounded-full bg-neutral-900 border border-neutral-800 text-neutral-300 hover:text-white flex items-center justify-center transition-colors" onclick="scrollRow('row-rpg-slider', 400)">›</button>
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
                    <span>💥 Action Intense & Combats</span>
                    <span class="wishflix-row__arrow">›</span>
                </h2>
                <div class="flex items-center gap-2">
                    <button class="w-8 h-8 rounded-full bg-neutral-900 border border-neutral-800 text-neutral-300 hover:text-white flex items-center justify-center transition-colors" onclick="scrollRow('row-action-slider', -400)">‹</button>
                    <button class="w-8 h-8 rounded-full bg-neutral-900 border border-neutral-800 text-neutral-300 hover:text-white flex items-center justify-center transition-colors" onclick="scrollRow('row-action-slider', 400)">›</button>
                </div>
            </div>

            <div class="wishflix-row__slider" id="row-action-slider">
                @foreach ($actionGames as $game)
                    @include('partials.game-card', ['game' => $game])
                @endforeach
            </div>
        </section>
    @endif

    <!-- 5. SECTION CATALOGUE COMPLET AVEC RECHERCHE ET FILTRE EN TEMPS RÉEL -->
    <section class="wish-section mt-14" aria-labelledby="catalogue-title">
        <header class="wish-section__header">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h2 class="wish-section__title" id="catalogue-title">
                        Tout le Catalogue
                    </h2>
                    <p class="wish-section__subtitle">
                        Recherche instantanée et filtres parmi l'intégralité des titres
                    </p>
                </div>

                <!-- Pills de catégories interactifs -->
                <div class="flex items-center gap-2 flex-wrap" id="category-pills">
                    <button class="cat-pill active px-3.5 py-1.5 rounded-full text-xs font-bold bg-[#E50914] text-white transition-all shadow-md" data-category="all">
                        Tous ({{ $games->count() }})
                    </button>
                    @foreach ($categories as $cat)
                        <button class="cat-pill px-3.5 py-1.5 rounded-full text-xs font-semibold bg-neutral-900 border border-neutral-800 text-neutral-300 hover:text-white hover:border-neutral-700 transition-all" data-category="{{ strtolower($cat->name) }}">
                            {{ $cat->name }} ({{ $cat->games_count ?? $cat->games()->count() }})
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Barre de recherche en temps réel -->
            <div class="wish-home__filter-bar">
                <div class="relative w-full">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-neutral-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </span>
                    <input
                        id="game-search"
                        type="search"
                        class="w-full pl-10 pr-4 py-3 bg-neutral-900/90 border border-neutral-700/80 rounded-md text-sm text-white placeholder-neutral-500 focus:outline-none focus:border-[#E50914] transition-colors"
                        placeholder="Rechercher par titre (ex: Witcher, Cyberpunk, Elden, Spider-Man...)"
                    />
                </div>
            </div>
        </header>

        <!-- Grille complète des jeux avec data-attributes pour filtrage JS instantané -->
        <div class="wish-home__grid" id="catalogue-grid">
            @forelse ($games as $game)
                <div class="catalog-item" data-title="{{ strtolower($game->title) }}" data-category="{{ strtolower($game->category->name ?? '') }}">
                    @include('partials.game-card', ['game' => $game])
                </div>
            @empty
                <div class="col-span-full py-16 text-center bg-neutral-900/40 rounded-xl border border-neutral-800">
                    <p class="text-lg text-neutral-400">Aucun jeu trouvé pour le moment.</p>
                </div>
            @endforelse
        </div>
        
        <div id="no-search-results" class="hidden py-16 text-center bg-neutral-900/40 rounded-xl border border-neutral-800 mt-6">
            <p class="text-lg text-neutral-400">Aucun jeu ne correspond à votre recherche.</p>
        </div>
    </section>

    <!-- SCRIPTS POUR L'EXPÉRIENCE INTERACTIVE NETFLIX -->
    <script>
        // 1. CARROUSEL HERO
        (function() {
            const slides = document.querySelectorAll('.wishflix-carousel__slide');
            const dots = document.querySelectorAll('.wishflix-carousel__dot');
            const prevBtn = document.getElementById('carousel-prev');
            const nextBtn = document.getElementById('carousel-next');
            const container = document.getElementById('hero-carousel');
            
            if (!slides.length) return;

            let currentIndex = 0;
            let autoPlayTimer = null;

            function goToSlide(index) {
                slides[currentIndex].classList.remove('active');
                dots[currentIndex]?.classList.remove('active');

                currentIndex = (index + slides.length) % slides.length;

                slides[currentIndex].classList.add('active');
                dots[currentIndex]?.classList.add('active');
            }

            function nextSlide() {
                goToSlide(currentIndex + 1);
            }

            function prevSlide() {
                goToSlide(currentIndex - 1);
            }

            function startAutoPlay() {
                stopAutoPlay();
                autoPlayTimer = setInterval(nextSlide, 6000);
            }

            function stopAutoPlay() {
                if (autoPlayTimer) clearInterval(autoPlayTimer);
            }

            prevBtn?.addEventListener('click', () => {
                prevSlide();
                startAutoPlay();
            });

            nextBtn?.addEventListener('click', () => {
                nextSlide();
                startAutoPlay();
            });

            dots.forEach(dot => {
                dot.addEventListener('click', () => {
                    const idx = parseInt(dot.getAttribute('data-index'), 10);
                    goToSlide(idx);
                    startAutoPlay();
                });
            });

            container?.addEventListener('mouseenter', stopAutoPlay);
            container?.addEventListener('mouseleave', startAutoPlay);

            startAutoPlay();
        })();

        // 2. SCROLL HORIZONTAL DES RANGÉES
        function scrollRow(sliderId, distance) {
            const slider = document.getElementById(sliderId);
            if (slider) {
                slider.scrollBy({ left: distance, behavior: 'smooth' });
            }
        }

        // 3. RECHERCHE ET FILTRE EN TEMPS RÉEL SANS RECHARGEMENT
        (function() {
            const searchInput = document.getElementById('game-search');
            const pills = document.querySelectorAll('.cat-pill');
            const items = document.querySelectorAll('.catalog-item');
            const noResults = document.getElementById('no-search-results');

            let currentCategory = 'all';
            let currentQuery = '';

            function applyFilters() {
                let visibleCount = 0;

                items.forEach(item => {
                    const title = item.getAttribute('data-title') || '';
                    const cat = item.getAttribute('data-category') || '';

                    const matchesQuery = !currentQuery || title.includes(currentQuery);
                    const matchesCategory = currentCategory === 'all' || cat === currentCategory;

                    if (matchesQuery && matchesCategory) {
                        item.style.display = '';
                        visibleCount++;
                    } else {
                        item.style.display = 'none';
                    }
                });

                if (noResults) {
                    noResults.classList.toggle('hidden', visibleCount > 0);
                }
            }

            searchInput?.addEventListener('input', function(e) {
                currentQuery = e.target.value.toLowerCase().trim();
                applyFilters();
            });

            pills.forEach(pill => {
                pill.addEventListener('click', function() {
                    pills.forEach(p => {
                        p.classList.remove('active', 'bg-[#E50914]', 'text-white');
                        p.classList.add('bg-neutral-900', 'text-neutral-300');
                    });
                    
                    this.classList.add('active', 'bg-[#E50914]', 'text-white');
                    this.classList.remove('bg-neutral-900', 'text-neutral-300');

                    currentCategory = this.getAttribute('data-category');
                    applyFilters();
                });
            });
        })();
    </script>
@endsection
