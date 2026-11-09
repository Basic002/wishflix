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
                <span id="wishlist-total-count">{{ $count }}</span> {{ $count > 1 ? 'jeux dans votre liste' : 'jeu dans votre liste' }}
            </div>
        </header>

        @if ($games->isNotEmpty())
            <div class="wish-wishlist__grid" id="wishlist-grid">
                @foreach ($games as $game)
                    <article class="game-card group" id="wishlist-card-{{ $game->id }}" aria-label="Jeu {{ $game->title }}">
                        <figure class="game-card__cover">
                            <img
                                src="{{ $game->cover_url }}"
                                alt="Affiche de {{ $game->title }}"
                                loading="lazy"
                                decoding="async"
                            />
                            <div class="game-card__overlay"></div>
                            <div class="game-card__top-badge">
                                <span>★</span>
                                <span>{{ number_format($game->rating, 1) }}</span>
                            </div>

                            <!-- Badges de toutes les plateformes disponibles sur l'affiche -->
                            @if ($game->platforms && $game->platforms->isNotEmpty())
                                <div class="absolute bottom-2.5 left-2.5 flex items-center gap-1 z-10 flex-wrap max-w-[90%]" aria-label="Plateformes disponibles">
                                    @foreach ($game->platforms as $platform)
                                        <span class="px-1.5 py-0.5 rounded text-[0.62rem] font-bold bg-black/85 text-neutral-200 border border-white/15 shadow-md">
                                            {{ $platform->name }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </figure>

                        <div class="game-card__body">
                            <div class="flex items-center justify-between gap-2">
                                <span class="game-card__match">{{ min(99, intval($game->rating * 20)) }}% Recommandé</span>
                                @if ($game->category)
                                    <span class="text-[0.65rem] uppercase font-bold tracking-wider px-1.5 py-0.5 rounded bg-neutral-800 text-neutral-300">
                                        {{ $game->category->name }}
                                    </span>
                                @endif
                            </div>

                            <h3 class="game-card__title group-hover:text-[#E50914] transition-colors" title="{{ $game->title }}">
                                {{ $game->title }}
                            </h3>

                            <div class="game-card__meta flex-wrap gap-x-2 gap-y-1">
                                <span>{{ $game->release_year }}</span>
                                <span>•</span>
                                <span>{{ $game->playtime_hours }}h</span>
                                @if ($game->platforms && $game->platforms->isNotEmpty())
                                    <span>•</span>
                                    <span class="text-neutral-200 font-semibold">{{ $game->platforms->pluck('name')->join(' • ') }}</span>
                                @endif
                            </div>

                            <p class="game-card__synopsis">
                                {{ $game->synopsis }}
                            </p>

                            <div class="game-card__actions">
                                <a class="game-card__btn-detail" href="{{ route('games.show', $game->id) }}">
                                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                    <span>Fiche</span>
                                </a>

                                <form method="POST" action="{{ route('wishlist.remove', $game->id) }}" class="inline m-0" onsubmit="return handleWishlistRemove(event, {{ $game->id }})">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="px-2.5 py-1.5 rounded text-xs font-semibold bg-neutral-800/80 hover:bg-red-950 hover:text-red-300 hover:border-red-800 text-neutral-400 border border-neutral-700 transition-colors flex items-center gap-1"
                                        title="Retirer de ma liste"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15" />
                                        </svg>
                                        <span>Retirer</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <!-- État vide Netflix -->
            <div class="py-20 text-center bg-neutral-900/30 rounded-2xl border border-neutral-800/80 max-w-xl mx-auto my-8 p-8" id="wishlist-empty-state">
                <div class="w-16 h-16 rounded-full bg-neutral-800/80 flex items-center justify-center mx-auto mb-4 text-2xl text-neutral-500">
                    ✚
                </div>
                <h2 class="text-xl font-bold text-white mb-2">Votre liste est vide</h2>
                <p class="text-sm text-neutral-400 mb-6">
                    Vous n'avez pas encore ajouté de jeux à votre wishlist. Parcourez le catalogue et cliquez sur le bouton « + » pour sauvegarder vos titres préférés.
                </p>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-6 py-2.5 rounded bg-[#E50914] text-white font-bold text-sm hover:bg-[#b80710] transition-colors shadow-lg shadow-red-950/40">
                    <span>Parcourir le catalogue</span>
                    <span>→</span>
                </a>
            </div>
        @endif
    </section>

    <!-- Script de suppression fluide AJAX -->
    <script>
        async function handleWishlistRemove(event, gameId) {
            event.preventDefault();
            const card = document.getElementById(`wishlist-card-${gameId}`);
            if (!card) return;

            try {
                const response = await fetch(`/wishlist/toggle/${gameId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                });

                if (response.ok) {
                    const data = await response.json();
                    
                    // Animation de suppression fluide
                    card.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                    card.style.opacity = '0';
                    card.style.transform = 'scale(0.9)';
                    
                    setTimeout(() => {
                        card.remove();
                        // Mise à jour des compteurs
                        const badgeNav = document.getElementById('nav-wishlist-badge');
                        const badgeMobile = document.getElementById('nav-wishlist-badge-mobile');
                        const totalCount = document.getElementById('wishlist-total-count');
                        if (badgeNav) badgeNav.textContent = data.count;
                        if (badgeMobile) badgeMobile.textContent = data.count;
                        if (totalCount) totalCount.textContent = data.count;

                        if (data.count === 0) {
                            window.location.reload();
                        }
                    }, 300);
                }
            } catch (err) {
                console.error(err);
            }
        }
    </script>
@endsection
