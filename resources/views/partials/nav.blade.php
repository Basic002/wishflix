<header class="wishflix-navbar fixed top-0 inset-x-0 z-50 transition-all duration-300" aria-label="Navigation principale">
    <div class="wishflix-navbar__inner max-w-7xl mx-auto px-4 sm:px-8 py-3 flex items-center justify-between">
        <!-- Logo et menu gauche -->
        <div class="flex items-center gap-8">
            <a class="wishflix-brand flex items-center gap-2 group" href="{{ route('home') }}">
                <span class="text-[#E50914] font-['Bebas_Neue'] text-3xl sm:text-4xl tracking-wider leading-none group-hover:scale-105 transition-transform">WISHFLIX</span>
            </a>

            <nav class="hidden md:flex items-center gap-5 text-sm font-medium" aria-label="Liens principaux">
                <a class="wishflix-navlink {{ request()->routeIs('home') ? 'wishflix-navlink--active' : '' }}" href="{{ route('home') }}">
                    Accueil
                </a>
                <a class="wishflix-navlink {{ request()->routeIs('wishlist') ? 'wishflix-navlink--active' : '' }}" href="{{ route('wishlist') }}">
                    Ma Wishlist
                    <span class="wishflix-navlink__badge">3</span>
                </a>
            </nav>
        </div>

        <!-- Section droite : Recherche, Profil & Connexion -->
        <div class="flex items-center gap-4">
            <!-- Lien vers Wishlist mobile -->
            <a class="md:hidden flex items-center text-neutral-300 hover:text-white" href="{{ route('wishlist') }}" title="Ma Wishlist">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                </svg>
            </a>

            <!-- Avatar profil Netflix style -->
            <div class="flex items-center gap-3">
                <div class="hidden sm:flex items-center gap-2">
                    <div class="w-8 h-8 rounded bg-gradient-to-tr from-[#E50914] to-[#f97316] flex items-center justify-center text-white text-xs font-bold shadow-md">
                        W
                    </div>
                    <span class="text-xs text-neutral-400 font-medium">Invité</span>
                </div>

                <a class="wishflix-btn-netflix text-xs font-semibold px-4 py-2 rounded bg-[#E50914] text-white hover:bg-[#b80710] transition-colors shadow-lg shadow-red-950/40" href="{{ route('login') }}">
                    Se connecter
                </a>
            </div>
        </div>
    </div>
</header>
