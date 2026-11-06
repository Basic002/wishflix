@php
    $isInWishlist = isset($wishlist) ? in_array($game->id, $wishlist) : in_array($game->id, session('wishlist', [1, 2, 3]));
@endphp

<article class="game-card group" aria-label="Jeu {{ $game->title }}">
    <figure class="game-card__cover">
        <img
            src="{{ $game->cover_url }}"
            alt="Affiche de {{ $game->title }}"
            loading="lazy"
            decoding="async"
        />
        <div class="game-card__overlay"></div>

        <!-- Badge de note dorée -->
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

        <h3 class="game-card__title group-hover:text-[#E50914] transition-colors" title="{{ $game->title }}">
            {{ $game->title }}
        </h3>

        <div class="game-card__meta">
            <span>{{ $game->release_year }}</span>
            <span>•</span>
            <span>{{ $game->playtime_hours }}h</span>
            @if ($game->platforms && $game->platforms->isNotEmpty())
                <span>•</span>
                <span class="truncate max-w-[5rem]">{{ $game->platforms->first()->name }}</span>
            @endif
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

            <button
                type="button"
                class="game-card__btn-wishlist {{ $isInWishlist ? 'active bg-[#E50914] border-[#E50914]' : '' }}"
                onclick="toggleWishlist(event, {{ $game->id }})"
                title="{{ $isInWishlist ? 'Retirer de ma wishlist' : 'Ajouter à ma wishlist' }}"
                aria-label="{{ $isInWishlist ? 'Retirer de la wishlist' : 'Ajouter à la wishlist' }}"
                data-game-id="{{ $game->id }}"
            >
                @if ($isInWishlist)
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                @else
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                @endif
            </button>
        </div>
    </div>
</article>
