@extends('layouts.app')

@section('title', 'WishFlix - Accueil')

@section('styles')
    @vite(['resources/css/home.css'])
@endsection

@section('content')
    @php
        $featuredGame = $featuredGame ?? ($games->where('featured', true)->first() ?? $games->first());
    @endphp

    @if ($featuredGame)
        <section class="hero wishflix-hero" aria-labelledby="hero-title">
            <figure class="wishflix-hero__backdrop">
                <img
                    src="{{ $featuredGame->cover_url }}"
                    alt="Image de couverture de {{ $featuredGame->title }}"
                    width="1600"
                    height="900"
                />
            </figure>
            <div class="wishflix-hero__veil" aria-hidden="true"></div>

            <div class="hero-content wishflix-hero__content">
                <div class="wishflix-hero__text">
                    <p class="wishflix-hero__kicker">Nouveauté WishFlix</p>
                    <div class="wishflix-hero__meta">
                        <span class="badge badge-primary">À la une</span>
                        @if ($featuredGame->category)
                            <span class="badge badge-ghost">{{ $featuredGame->category->name }}</span>
                        @endif
                        @if ($featuredGame->platforms && $featuredGame->platforms->isNotEmpty())
                            <span class="badge badge-outline">{{ $featuredGame->platforms->pluck('name')->join(', ') }}</span>
                        @endif
                    </div>

                    <h1 id="hero-title" class="wishflix-hero__title">
                        {{ $featuredGame->title }}
                    </h1>
                    <p class="wishflix-hero__description">
                        {{ $featuredGame->synopsis }}
                    </p>
                    <p class="wishflix-hero__details">
                        {{ $featuredGame->release_year }} | {{ $featuredGame->rating }}/5 | {{ $featuredGame->playtime_hours }}h de jeu
                    </p>

                    <div class="wishflix-hero__actions">
                        <a class="btn btn-primary btn-lg" href="{{ route('games.show', $featuredGame->id) }}">
                            Voir la fiche
                        </a>
                        <button class="btn btn-outline btn-lg">
                            Ajouter à la wishlist
                        </button>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section class="wish-section" aria-labelledby="catalogue-title">
        <header class="wish-section__header">
            <div>
                <h2 class="wish-section__title" id="catalogue-title">
                    Catalogue
                </h2>
                <p class="wish-section__subtitle">
                    Filtres, navigation et cards dynamiques
                </p>
            </div>
            <div class="wish-section__actions">
                <div class="wish-home__filters">
                    <label class="form-control wish-home__search" for="game-search">
                        <span class="label-text">Rechercher</span>
                        <input
                            id="game-search"
                            type="search"
                            class="input input-bordered"
                            placeholder="Titre ou mot-clé"
                        />
                    </label>

                    <label class="form-control" for="game-category">
                        <span class="label-text">Catégorie</span>
                        <select id="game-category" class="select select-bordered">
                            <option value="all">Toutes</option>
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
                    </label>

                    <button class="btn btn-secondary">
                        Disponibles uniquement
                    </button>
                </div>
            </div>
        </header>

        <div class="wish-section__stats">
            <div
                class="stats shadow wish-home__stats"
                role="group"
                aria-label="Statistiques catalogue"
            >
                <div class="stat">
                    <div class="stat-title">Jeux disponibles</div>
                    <div class="stat-value text-primary">{{ $games->count() }}</div>
                </div>

                <div class="stat">
                    <div class="stat-title">Résultats filtrés</div>
                    <div class="stat-value text-secondary">{{ $games->count() }}</div>
                </div>

                <div class="stat">
                    <div class="stat-title">Ma wishlist</div>
                    <div class="stat-value text-accent">3</div>
                </div>
            </div>
        </div>

        <div class="wish-section__content">
            <div class="wish-home__grid">
                @forelse ($games as $game)
                    <article
                        class="card movie-card game-card"
                        aria-label="Jeu {{ $game->title }}"
                    >
                        <figure class="game-card__cover">
                            <img
                                src="{{ $game->cover_url }}"
                                alt="Affiche de {{ $game->title }}"
                                width="300"
                                height="450"
                            />
                        </figure>

                        <div class="card-body game-card__body">
                            <div class="game-card__badges">
                                @if ($game->category)
                                    <span class="badge badge-secondary">{{ $game->category->name }}</span>
                                @endif
                                <span class="badge badge-success">{{ is_object($game->status) ? $game->status->value : ucfirst($game->status ?? 'Disponible') }}</span>
                            </div>

                            <h3 class="card-title game-card__title">{{ $game->title }}</h3>
                            <p class="game-card__meta">
                                {{ $game->release_year }}
                                @if ($game->platforms && $game->platforms->isNotEmpty())
                                    - {{ $game->platforms->pluck('name')->join(', ') }}
                                @endif
                            </p>

                            <div class="game-card__rating" aria-label="Note moyenne">
                                <span class="game-card__rating-value">{{ $game->rating }}</span>
                                <span class="game-card__rating-max">/5</span>
                            </div>

                            <p class="game-card__synopsis">
                                {{ $game->synopsis }}
                            </p>

                            <div class="card-actions game-card__actions">
                                <a
                                    class="btn btn-sm btn-ghost"
                                    href="{{ route('games.show', $game->id) }}"
                                    aria-label="Voir les détails de {{ $game->title }}"
                                >
                                    Détails
                                </a>
                                <button class="btn btn-sm btn-outline">Wishlist</button>
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="col-span-full text-center py-8">Aucun jeu pour le moment.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
