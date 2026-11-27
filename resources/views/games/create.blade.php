@extends('layouts.app')

@section('title', 'Nouveau jeu')

@section('content')
<section class="max-w-2xl mx-auto px-4" style="padding-top: 7.5rem; padding-bottom: 5rem;">
  <div class="card bg-base-200 shadow-xl border border-neutral-800">
    <div class="card-body">
      <h1 class="card-title text-2xl font-bold mb-4">Nouveau jeu</h1>

      <form method="POST" action="{{ route('games.store') }}" class="grid gap-4">
        @csrf
        <fieldset class="fieldset">
          <legend class="fieldset-legend text-sm font-semibold mb-1">Titre</legend>
          <input type="text" name="title" class="input w-full bg-neutral-900 border border-neutral-700" />
        </fieldset>

        <fieldset class="fieldset">
          <legend class="fieldset-legend text-sm font-semibold mb-1">Synopsis</legend>
          <textarea name="synopsis" class="textarea w-full h-28 bg-neutral-900 border border-neutral-700"></textarea>
        </fieldset>

        <div class="grid sm:grid-cols-3 gap-3">
          <fieldset class="fieldset">
            <legend class="fieldset-legend text-sm font-semibold mb-1">Année de sortie</legend>
            <input type="number" name="release_year" class="input w-full bg-neutral-900 border border-neutral-700" />
          </fieldset>

          <fieldset class="fieldset">
            <legend class="fieldset-legend text-sm font-semibold mb-1">Note (sur 10)</legend>
            <input type="number" step="0.1" name="rating" class="input w-full bg-neutral-900 border border-neutral-700" />
          </fieldset>

          <fieldset class="fieldset">
            <legend class="fieldset-legend text-sm font-semibold mb-1">Durée (heures)</legend>
            <input type="number" name="playtime_hours" class="input w-full bg-neutral-900 border border-neutral-700" />
          </fieldset>
        </div>

        <fieldset class="fieldset">
          <legend class="fieldset-legend text-sm font-semibold mb-1">URL de la jaquette</legend>
          <input type="text" name="cover_url" class="input w-full bg-neutral-900 border border-neutral-700" placeholder="https://…" />
        </fieldset>

        <div class="grid sm:grid-cols-2 gap-3">
          <fieldset class="fieldset">
            <legend class="fieldset-legend text-sm font-semibold mb-1">Statut</legend>
            <select name="status" class="select w-full bg-neutral-900 border border-neutral-700">
              <option value="released">Sorti</option>
              <option value="upcoming">À venir</option>
              <option value="early_access">Accès anticipé</option>
            </select>
          </fieldset>

          <fieldset class="fieldset">
            <legend class="fieldset-legend text-sm font-semibold mb-1">Catégorie</legend>
            <select name="category_id" class="select w-full bg-neutral-900 border border-neutral-700">
              @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
              @endforeach
            </select>
          </fieldset>
        </div>

        <fieldset class="fieldset bg-base-100 border border-neutral-700/80 rounded-box p-4">
          <legend class="fieldset-legend text-sm font-semibold mb-2">Plateformes</legend>
          <div class="flex flex-wrap gap-4">
            @foreach ($platforms as $platform)
              <label class="label cursor-pointer flex items-center gap-2">
                <input type="checkbox" name="platform_ids[]" value="{{ $platform->id }}" class="checkbox checkbox-primary" />
                <span class="text-sm">{{ $platform->name }}</span>
              </label>
            @endforeach
          </div>
        </fieldset>

        <fieldset class="fieldset">
          <label class="label cursor-pointer flex items-center gap-3">
            <input type="checkbox" name="featured" value="1" class="toggle toggle-primary" />
            <span class="text-sm font-semibold">À la une</span>
          </label>
        </fieldset>

        <div class="card-actions justify-end mt-4 flex items-center gap-2">
          <a href="{{ route('home') }}" class="btn btn-ghost">Annuler</a>
          <button type="submit" class="btn btn-primary bg-[#E50914] hover:bg-[#b80710] border-none text-white">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>
</section>
@endsection
