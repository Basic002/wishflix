<!doctype html>
<html lang="fr" data-theme="dark">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'WishFlix — Regardez vos jeux préférés')</title>
    
    <!-- Google Fonts : Inter & Bebas Neue pour l'ambiance cinématographique Netflix -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])
    @yield('styles')
  </head>
  <body class="bg-[#141414] text-white font-['Inter',sans-serif] selection:bg-[#E50914] selection:text-white">
    <div class="wishflix-shell min-h-screen flex flex-col bg-[#141414]">
      @include('partials.nav')

      <main class="wishflix-main flex-1 w-full" id="contenu-principal">
        @yield('content')
      </main>

      <footer class="wishflix-footer py-12 px-6 border-t border-neutral-800/60 bg-[#0d0d0d] text-neutral-400 text-sm mt-16" aria-label="Pied de page">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4">
          <div class="flex items-center gap-3">
            <span class="text-[#E50914] font-['Bebas_Neue'] text-2xl tracking-wider">WISHFLIX</span>
            <span class="text-xs text-neutral-500">© 2026 WishFlix, Inc. Tous droits réservés.</span>
          </div>
          <div class="flex items-center gap-6 text-xs text-neutral-500">
            <a href="{{ route('home') }}" class="hover:text-neutral-300 transition-colors">Conditions d'utilisation</a>
            <a href="{{ route('home') }}" class="hover:text-neutral-300 transition-colors">Confidentialité</a>
            <a href="{{ route('home') }}" class="hover:text-neutral-300 transition-colors">Centre d'aide</a>
          </div>
        </div>
      </footer>
    </div>

    <!-- Script global pour la navbar réactive au scroll -->
    <script>
      (function() {
        const nav = document.getElementById('main-navbar');
        if (!nav) return;
        const handleScroll = () => {
          if (window.scrollY > 25) {
            nav.classList.add('scrolled');
          } else {
            nav.classList.remove('scrolled');
          }
        };
        window.addEventListener('scroll', handleScroll, { passive: true });
        handleScroll();
      })();
    </script>
  </body>
</html>
