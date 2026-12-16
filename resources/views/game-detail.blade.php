@extends('layouts.app')

@section('title', 'WishFlix — ' . $game->title)

@section('styles')
    @vite(['resources/css/game-detail.css'])
@endsection

@section('content')
    <section class="wish-detail">
        <figure class="wish-detail__backdrop">
            <img
                src="{{ $game->hero_backdrop }}"
                alt="Image de couverture de {{ $game->title }}"
            />
        </figure>

        <div class="wish-detail__veil" aria-hidden="true"></div>

        <div class="wish-detail__content">
            <a class="wish-detail__back-link" href="{{ route('home') }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                <span>Retour au catalogue</span>
            </a>

            <div class="flex items-center gap-2 mb-2">
                <span class="text-[#E50914] font-['Bebas_Neue'] text-xl tracking-wider">WISHFLIX ORIGINAL</span>
                <span class="text-xs text-neutral-400 font-bold uppercase tracking-widest">• FICHE OFFICIELLE</span>
            </div>

            <h1 class="wish-detail__title">{{ $game->title }}</h1>

            <div class="wish-detail__meta">
                <span class="wish-detail__match">
                    {{ min(99, intval($game->rating * 20)) }}% Recommandé
                </span>
                <span class="px-2.5 py-0.5 rounded text-xs font-bold border border-neutral-600 text-neutral-200">
                    {{ $game->release_year }}
                </span>
                <span class="px-2.5 py-0.5 rounded text-xs font-semibold bg-neutral-800 text-neutral-200">
                    {{ $game->playtime_hours }}h de jeu
                </span>
                @if ($game->category)
                    <span class="px-2.5 py-0.5 rounded text-xs font-bold bg-[#E50914]/25 text-[#ff4d58] border border-[#E50914]/40">
                        {{ $game->category->name }}
                    </span>
                @endif
                <span class="px-2.5 py-0.5 rounded text-xs font-bold bg-neutral-800 text-[#46d369] border border-[#46d369]/30">
                    {{ $game->status_label }}
                </span>
            </div>

            <p class="wish-detail__description">
                {{ $game->synopsis }}
            </p>

            <div class="wish-detail__platforms-section">
                <h4 class="text-xs font-bold uppercase tracking-wider text-neutral-400 mb-2">Plateformes disponibles :</h4>
                <div class="flex flex-wrap gap-2">
                    @if ($game->platforms && $game->platforms->isNotEmpty())
                        @foreach ($game->platforms as $platform)
                            <span class="px-3 py-1 rounded-md text-xs font-semibold bg-neutral-800/90 border border-neutral-700 text-white flex items-center gap-1.5 shadow-sm">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#E50914]"></span>
                                {{ $platform->name }}
                            </span>
                        @endforeach
                    @else
                        <span class="text-xs text-neutral-400 italic">Non renseigné</span>
                    @endif
                </div>
            </div>

            <ul class="wish-detail__facts" aria-label="Informations sur le jeu">
                <li class="wish-detail__fact-item">
                    <span class="wish-detail__fact-label">Note des joueurs</span>
                    <span class="wish-detail__fact-value text-[#f5c518] flex items-center gap-1">
                        ★ {{ number_format($game->rating, 1) }} <span class="text-xs font-normal text-neutral-400">/ 5</span>
                    </span>
                </li>
                <li class="wish-detail__fact-item">
                    <span class="wish-detail__fact-label">Temps estimé</span>
                    <span class="wish-detail__fact-value">{{ $game->playtime_hours }} heures</span>
                </li>
                <li class="wish-detail__fact-item">
                    <span class="wish-detail__fact-label">Année de sortie</span>
                    <span class="wish-detail__fact-value">{{ $game->release_year }}</span>
                </li>
                <li class="wish-detail__fact-item">
                    <span class="wish-detail__fact-label">Genre</span>
                    <span class="wish-detail__fact-value">{{ $game->category->name ?? 'Général' }}</span>
                </li>
            </ul>

            <div class="wish-detail__actions">
                @auth
                    @php($inWishlist = Auth::user()->wishlist->contains($game))
                    <span class="inline-flex" data-wishlist-game="{{ $game->id }}">
                        <span class="badge badge-success gap-1 py-3 px-4 font-semibold" data-wishlist-added @unless ($inWishlist) hidden @endunless>✓ Dans votre wishlist</span>
                        <form method="POST" action="{{ route('wishlist.store', $game) }}" class="inline m-0" data-wishlist-form @if ($inWishlist) hidden @endif>
                            @csrf
                            <button type="submit" class="wishflix-btn-play border-0">
                                <svg class="w-5 h-5 fill-none stroke-current" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                                <span>Ajouter à ma wishlist</span>
                            </button>
                        </form>
                    </span>
                @endauth

                <a class="wishflix-btn-info" href="{{ route('wishlist') }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                    </svg>
                    <span>Consulter ma liste</span>
                </a>
            </div>

            @canany(['update', 'delete'], $game)
            <div class="flex items-center gap-3 mt-4 pt-3 border-t border-neutral-800">
                @can('update', $game)
                    <a href="{{ route('games.edit', $game) }}" class="btn btn-sm btn-outline border-neutral-700 hover:border-white text-white">Modifier</a>
                @endcan

                @can('delete', $game)
                    <form method="POST" action="{{ route('games.destroy', $game) }}" class="inline m-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-error" onclick="return confirm('Confirmer la suppression de ce jeu ?')">Supprimer</button>
                    </form>
                @endcan
            </div>
            @endcanany
        </div>
    </section>
@endsection
