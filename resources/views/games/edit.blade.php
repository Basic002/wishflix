@extends('layouts.app')

@section('title', 'Modifier le jeu — ' . $game->title)

@section('content')
<section class="max-w-2xl mx-auto px-4" style="padding-top: 7.5rem; padding-bottom: 5rem;">
  <div class="card bg-base-200 shadow-xl border border-neutral-800">
    <div class="card-body">
      <div class="flex items-center justify-between mb-4">
        <h1 class="card-title text-2xl font-bold">Modifier le jeu</h1>
        <span class="text-xs text-neutral-400">ID: #{{ $game->id }}</span>
      </div>

      <form method="POST" action="{{ route('games.update', $game) }}" enctype="multipart/form-data" class="grid gap-4">
        @csrf
        @method('PUT')

        <fieldset class="fieldset">
          <legend class="fieldset-legend text-sm font-semibold mb-1">Titre</legend>
          <input type="text" name="title" value="{{ old('title', $game->title) }}" class="input w-full bg-neutral-900 border border-neutral-700 @error('title') border-error @enderror" />
          @error('title')
            <p class="label text-error text-xs text-red-500 font-medium mt-1">{{ $message }}</p>
          @enderror
        </fieldset>

        <fieldset class="fieldset">
          <legend class="fieldset-legend text-sm font-semibold mb-1">Synopsis</legend>
          <textarea name="synopsis" class="textarea w-full h-28 bg-neutral-900 border border-neutral-700 @error('synopsis') border-error @enderror">{{ old('synopsis', $game->synopsis) }}</textarea>
          @error('synopsis')
            <p class="label text-error text-xs text-red-500 font-medium mt-1">{{ $message }}</p>
          @enderror
        </fieldset>

        <div class="grid sm:grid-cols-3 gap-3">
          <fieldset class="fieldset">
            <legend class="fieldset-legend text-sm font-semibold mb-1">Année de sortie</legend>
            <input type="number" name="release_year" value="{{ old('release_year', $game->release_year) }}" class="input w-full bg-neutral-900 border border-neutral-700 @error('release_year') border-error @enderror" />
            @error('release_year')
              <p class="label text-error text-xs text-red-500 font-medium mt-1">{{ $message }}</p>
            @enderror
          </fieldset>

          <fieldset class="fieldset">
            <legend class="fieldset-legend text-sm font-semibold mb-1">Note (sur 5)</legend>
            <input type="number" step="0.1" min="0" max="5" name="rating" value="{{ old('rating', $game->rating) }}" class="input w-full bg-neutral-900 border border-neutral-700 @error('rating') border-error @enderror" />
            @error('rating')
              <p class="label text-error text-xs text-red-500 font-medium mt-1">{{ $message }}</p>
            @enderror
          </fieldset>

          <fieldset class="fieldset">
            <legend class="fieldset-legend text-sm font-semibold mb-1">Durée (heures)</legend>
            <input type="number" name="playtime_hours" value="{{ old('playtime_hours', $game->playtime_hours) }}" class="input w-full bg-neutral-900 border border-neutral-700 @error('playtime_hours') border-error @enderror" />
            @error('playtime_hours')
              <p class="label text-error text-xs text-red-500 font-medium mt-1">{{ $message }}</p>
            @enderror
          </fieldset>
        </div>

        <fieldset class="fieldset">
          <legend class="fieldset-legend text-sm font-semibold mb-1">Nouvelle jaquette (fichier image, max 2 Mo)</legend>
          <input type="file" name="cover" accept="image/*" class="file-input w-full bg-neutral-900 border border-neutral-700 @error('cover') border-error @enderror" />
          @error('cover')
            <p class="label text-error text-xs text-red-500 font-medium mt-1">{{ $message }}</p>
          @enderror
        </fieldset>

        <fieldset class="fieldset">
          <legend class="fieldset-legend text-sm font-semibold mb-1">Ou URL de la jaquette</legend>
          <input type="text" name="cover_url" value="{{ old('cover_url', $game->cover_url) }}" class="input w-full bg-neutral-900 border border-neutral-700 @error('cover_url') border-error @enderror" placeholder="https://…" />
          @error('cover_url')
            <p class="label text-error text-xs text-red-500 font-medium mt-1">{{ $message }}</p>
          @enderror
        </fieldset>

        <div class="grid sm:grid-cols-2 gap-3">
          <fieldset class="fieldset">
            <legend class="fieldset-legend text-sm font-semibold mb-1">Statut</legend>
            <select name="status" class="select w-full bg-neutral-900 border border-neutral-700 @error('status') border-error @enderror">
              <option value="released" @selected(old('status', $game->status) === 'released')>Sorti</option>
              <option value="upcoming" @selected(old('status', $game->status) === 'upcoming')>À venir</option>
              <option value="early_access" @selected(old('status', $game->status) === 'early_access')>Accès anticipé</option>
            </select>
            @error('status')
              <p class="label text-error text-xs text-red-500 font-medium mt-1">{{ $message }}</p>
            @enderror
          </fieldset>

          <fieldset class="fieldset">
            <legend class="fieldset-legend text-sm font-semibold mb-1">Catégorie</legend>
            <select name="category_id" class="select w-full bg-neutral-900 border border-neutral-700 @error('category_id') border-error @enderror">
              @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((int) old('category_id', $game->category_id) === $category->id)>{{ $category->name }}</option>
              @endforeach
            </select>
            @error('category_id')
              <p class="label text-error text-xs text-red-500 font-medium mt-1">{{ $message }}</p>
            @enderror
          </fieldset>
        </div>

        <fieldset class="fieldset bg-base-100 border border-neutral-700/80 rounded-box p-4">
          <legend class="fieldset-legend text-sm font-semibold mb-2">Plateformes</legend>
          <div class="flex flex-wrap gap-4">
            @foreach ($platforms as $platform)
              <label class="label cursor-pointer flex items-center gap-2">
                <input type="checkbox" name="platform_ids[]" value="{{ $platform->id }}" @checked(in_array($platform->id, old('platform_ids', $game->platforms->pluck('id')->all()))) class="checkbox checkbox-primary" />
                <span class="text-sm">{{ $platform->name }}</span>
              </label>
            @endforeach
          </div>
          @error('platform_ids.*')
            <p class="label text-error text-xs text-red-500 font-medium mt-2">{{ $message }}</p>
          @enderror
        </fieldset>

        <fieldset class="fieldset">
          <label class="label cursor-pointer flex items-center gap-3">
            <input type="hidden" name="featured" value="0" />
            <input type="checkbox" name="featured" value="1" @checked(old('featured', $game->featured)) class="toggle toggle-primary" />
            <span class="text-sm font-semibold">À la une</span>
          </label>
          @error('featured')
            <p class="label text-error text-xs text-red-500 font-medium mt-1">{{ $message }}</p>
          @enderror
        </fieldset>

        <div class="card-actions justify-end mt-4 flex items-center gap-2">
          <a href="{{ route('games.show', $game->id) }}" class="btn btn-ghost">Annuler</a>
          <button type="submit" class="btn btn-primary bg-[#E50914] hover:bg-[#b80710] border-none text-white">Mettre à jour</button>
        </div>
      </form>
    </div>
  </div>
</section>
@endsection
