@extends('layouts.app')

@section('title', 'WishFlix — Page introuvable (404)')

@section('styles')
    @vite(['resources/css/404.css'])
@endsection

@section('content')
    <section class="wish-not-found" aria-labelledby="not-found-title">
        <div class="wish-not-found__code">404</div>
        <h2 id="not-found-title">Vous êtes perdu dans l'univers ?</h2>
        <p>
            Désolé, nous n'avons pas trouvé cette page. Vous découvrirez des centaines d'autres titres incroyables sur la page d'accueil.
        </p>
        <a class="wishflix-btn-netflix text-sm font-bold px-6 py-3 rounded bg-[#E50914] text-white hover:bg-[#b80710] transition-transform hover:scale-105 shadow-xl shadow-red-950/50" href="{{ route('home') }}">
            Accueil WishFlix
        </a>
    </section>
@endsection
