<!doctype html>
<html lang="fr" data-theme="dark">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'WishFlix — Regardez vos jeux préférés')</title>
    
    <link rel="preconnect" href="https://shared.fastly.steamstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://shared.fastly.steamstatic.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.23/dist/full.min.css" rel="stylesheet" type="text/css" />

    @vite(['resources/css/app.css'])
    @yield('styles')
  </head>
  <body class="bg-[#141414] text-white font-['Inter',sans-serif] selection:bg-[#E50914] selection:text-white">
    <div id="wishflix-toast" class="fixed bottom-6 right-6 z-50 transform translate-y-12 opacity-0 pointer-events-none transition-all duration-300 px-5 py-3 rounded-lg bg-neutral-900/95 border border-neutral-700 text-white text-sm font-semibold shadow-2xl flex items-center gap-3 backdrop-blur-md">
        <span id="wishflix-toast-icon" class="text-emerald-400 text-lg font-bold">✓</span>
        <span id="wishflix-toast-msg">Opération réussie</span>
    </div>

    @if (session('success') || session('info'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("{{ session('success') ?? session('info') }}", "{{ session('success') ? '✓' : 'ℹ' }}");
            });
        </script>
    @endif

    <div class="wishflix-shell min-h-screen flex flex-col bg-[#141414]">
      @include('partials.nav')

      <main class="wishflix-main flex-1 w-full" id="contenu-principal">
        @include('partials.flash')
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

      let toastTimer = null;
      function showToast(message, icon = '✓') {
        const toast = document.getElementById('wishflix-toast');
        const msg = document.getElementById('wishflix-toast-msg');
        const ico = document.getElementById('wishflix-toast-icon');
        if (!toast || !msg) return;

        msg.textContent = message;
        if (ico) ico.textContent = icon;

        toast.classList.remove('translate-y-12', 'opacity-0', 'pointer-events-none');
        toast.classList.add('translate-y-0', 'opacity-100');

        if (toastTimer) clearTimeout(toastTimer);
        toastTimer = setTimeout(() => {
          toast.classList.add('translate-y-12', 'opacity-0', 'pointer-events-none');
          toast.classList.remove('translate-y-0', 'opacity-100');
        }, 3200);
      }

      document.addEventListener('submit', async (event) => {
        const form = event.target.closest('form[data-wishlist-form]');
        if (!form) return;
        event.preventDefault();

        const button = form.querySelector('button[type="submit"]');
        if (button) button.disabled = true;

        let data;
        try {
          const response = await fetch(form.action, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: new FormData(form),
          });
          if (!response.ok) throw new Error(response.status);
          data = await response.json();
        } catch (error) {
          form.submit();
          return;
        }

        if (button) button.disabled = false;

        document.querySelectorAll(`[data-wishlist-game="${data.game_id}"]`).forEach((wrapper) => {
          wrapper.querySelector('[data-wishlist-added]')?.toggleAttribute('hidden', !data.in_wishlist);
          wrapper.querySelector('form[data-wishlist-form]')?.toggleAttribute('hidden', data.in_wishlist);
        });

        if (!data.in_wishlist) {
          document.querySelectorAll(`[data-wishlist-card="${data.game_id}"]`).forEach((card) => card.remove());
        }

        document.querySelectorAll('[data-wishlist-count]').forEach((badge) => {
          badge.textContent = data.count;
        });

        document.dispatchEvent(new CustomEvent('wishlist:change', { detail: data }));
        showToast(data.message, '✓');
      });

    </script>
  </body>
</html>
