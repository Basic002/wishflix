<header class="wishflix-navbar fixed top-0 inset-x-0 z-50 transition-all duration-300" id="main-navbar" aria-label="Navigation principale">
    <div class="wishflix-navbar__inner max-w-7xl mx-auto px-4 sm:px-8 py-3.5 flex items-center justify-between">
        <!-- Logo et menu gauche -->
        <div class="flex items-center gap-8">
            <a class="wishflix-brand group select-none" href="{{ route('home') }}" aria-label="WishFlix Accueil">
                <!-- Emblème W stylized gaming Netflix -->
                <div class="wishflix-logo-icon">
                    <svg class="w-8 h-8" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="wfGrad1" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#ff333d" />
                                <stop offset="100%" stop-color="#ab050d" />
                            </linearGradient>
                            <linearGradient id="wfGrad2" x1="0%" y1="0%" x2="0%" y2="100%">
                                <stop offset="0%" stop-color="#ffffff" stop-opacity="0.3" />
                                <stop offset="100%" stop-color="#000000" stop-opacity="0.35" />
                            </linearGradient>
                        </defs>
                        <rect width="36" height="36" rx="9" fill="#181818" stroke="rgba(229, 9, 20, 0.5)" stroke-width="1.5" />
                        <path d="M7 9.5L12.5 26.5L18 15.5L23.5 26.5L29 9.5H24.5L21 21L18 12.5L15 21L11.5 9.5H7Z" fill="url(#wfGrad1)" />
                        <path d="M7 9.5L12.5 26.5L18 15.5L23.5 26.5L29 9.5H24.5L21 21L18 12.5L15 21L11.5 9.5H7Z" fill="url(#wfGrad2)" />
                    </svg>
                </div>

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
