@auth
    @php($wishlistCount = Auth::user()->wishlist()->count())
@endauth
<header class="wishflix-navbar fixed top-0 inset-x-0 z-50 transition-all duration-300" id="main-navbar" aria-label="Navigation principale">
    <div class="wishflix-navbar__inner max-w-7xl mx-auto px-4 sm:px-8 py-3.5 flex items-center justify-between">
        <!-- Logo et menu gauche -->
        <div class="flex items-center gap-8">
            <a class="wishflix-brand select-none" href="{{ route('home') }}" aria-label="WishFlix Accueil">
                <div class="wishflix-logo-text-wrapper">
                    <span class="wishflix-logo-text">WISHFLIX</span>
                    <span class="wishflix-logo-glow" aria-hidden="true">WISHFLIX</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-6 text-sm font-medium" aria-label="Liens principaux">
                <a class="wishflix-navlink {{ request()->routeIs('home') ? 'wishflix-navlink--active' : '' }}" href="{{ route('home') }}">
                    Accueil
                </a>
                <a class="wishflix-navlink {{ request()->routeIs('wishlist') ? 'wishflix-navlink--active' : '' }}" href="{{ route('wishlist') }}">
                    Ma Wishlist
                    @auth
                        <span class="wishflix-navlink__badge" id="nav-wishlist-badge">{{ $wishlistCount }}</span>
                    @endauth
                </a>
                @can('admin')
                <a class="wishflix-navlink {{ request()->routeIs('categories.*') ? 'wishflix-navlink--active' : '' }}" href="{{ route('categories.index') }}">
                    Catégories
                </a>
                <a class="wishflix-navlink {{ request()->routeIs('platforms.*') ? 'wishflix-navlink--active' : '' }}" href="{{ route('platforms.index') }}">
                    Plateformes
                </a>
                @endcan
                @can('create', App\Models\Game::class)
                <a href="{{ route('games.create') }}" class="btn btn-sm btn-primary btn-outline text-white border-neutral-700 hover:bg-[#E50914] hover:border-[#E50914]">Nouveau jeu</a>
                @endcan
            </nav>
        </div>

        <!-- Section droite : Profil & Connexion -->
        <div class="flex items-center gap-4">
            <!-- Lien vers Wishlist mobile -->
            <a class="md:hidden relative flex items-center text-neutral-300 hover:text-white" href="{{ route('wishlist') }}" title="Ma Wishlist">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                </svg>
                @auth
                    <span class="absolute -top-1.5 -right-2 bg-[#E50914] text-white text-[0.65rem] font-bold rounded-full w-4 h-4 flex items-center justify-center" id="nav-wishlist-badge-mobile">
                        {{ $wishlistCount }}
                    </span>
                @endauth
            </a>

            @auth
                <!-- Avatar et menu profil connecté -->
                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded bg-gradient-to-tr from-[#E50914] to-[#f97316] flex items-center justify-center text-white text-xs font-bold shadow-md">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <span class="hidden sm:inline text-xs text-neutral-300 font-medium">
                            {{ Auth::user()->name }}
                        </span>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="inline m-0">
                        @csrf
                        <button type="submit" class="text-xs font-semibold px-3 py-1.5 rounded bg-neutral-800 text-neutral-300 hover:text-white hover:bg-neutral-700 transition-colors border border-neutral-700">
                            Déconnexion
                        </button>
                    </form>
                </div>
            @endauth

            @guest
                <!-- État invité avec bouton connexion -->
                <div class="flex items-center gap-3">
                    <div class="hidden sm:flex items-center gap-2">
                        <div class="w-8 h-8 rounded bg-neutral-800 border border-neutral-700 flex items-center justify-center text-neutral-400 text-xs font-bold">
                            ?
                        </div>
                        <span class="text-xs text-neutral-400 font-medium">Invité</span>
                    </div>

                    <a class="wish-nav-register whitespace-nowrap text-xs font-semibold px-3 sm:px-4 py-2 rounded text-white transition-colors" href="{{ route('register') }}">
                        S'inscrire
                    </a>

                    <a class="wishflix-btn-netflix whitespace-nowrap text-xs font-semibold px-3 sm:px-4 py-2 rounded bg-[#E50914] text-white hover:bg-[#b80710] transition-colors shadow-lg shadow-red-950/40" href="{{ route('login') }}">
                        Se connecter
                    </a>
                </div>
            @endguest
        </div>
    </div>
</header>
