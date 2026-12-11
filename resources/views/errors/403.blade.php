@extends('layouts.app')

@section('title', 'WishFlix — Accès refusé (403)')

@section('styles')
    @vite(['resources/css/404.css'])
@endsection

@section('content')
    <section class="wish-not-found" aria-labelledby="forbidden-title">
        <div class="wish-not-found__code">403</div>
        <h2 id="forbidden-title">Cette zone est réservée</h2>
        <p>
            Vous n'avez pas les droits nécessaires pour accéder à cette page. Le back-office du catalogue est réservé aux administrateurs.
        </p>
        <a class="wishflix-btn-netflix text-sm font-bold px-6 py-3 rounded bg-[#E50914] text-white hover:bg-[#b80710] transition-transform hover:scale-105 shadow-xl shadow-red-950/50" href="{{ route('home') }}">
            Retour au catalogue
        </a>
    </section>
@endsection
