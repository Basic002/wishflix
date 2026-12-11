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

            {{-- US2 : badge si le jeu est déjà dans la wishlist, sinon bouton « Ajouter » (rien pour un invité) --}}
            @auth
                @if (in_array($game->id, $wishlistIds ?? []))
                    <span class="badge badge-success badge-sm font-semibold">✓ Dans ma wishlist</span>
                @else
                    <form method="POST" action="{{ route('wishlist.store', $game) }}" class="inline m-0">
                        @csrf
                        <button type="submit" class="btn btn-xs btn-outline text-white border-neutral-600 hover:bg-[#E50914] hover:border-[#E50914]" aria-label="Ajouter {{ $game->title }} à ma wishlist">
                            + Ajouter
                        </button>
                    </form>
                @endif
            @endauth
        </div>
    </div>
</article>
