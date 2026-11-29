@extends('layouts.app')

@section('title', 'Modifier la catégorie — ' . $category->name)

@section('content')
<section class="max-w-md mx-auto px-4" style="padding-top: 7.5rem; padding-bottom: 5rem;">
  <div class="card bg-base-200 shadow-xl border border-neutral-800">
    <div class="card-body">
      <h1 class="card-title text-2xl font-bold mb-4">Modifier la catégorie</h1>

      <form method="POST" action="{{ route('categories.update', $category) }}" class="grid gap-4">
        @csrf
        @method('PUT')

        <fieldset class="fieldset">
          <legend class="fieldset-legend text-sm font-semibold mb-1">Nom</legend>
          <input type="text" name="name" value="{{ old('name', $category->name) }}" maxlength="50" class="input w-full bg-neutral-900 border border-neutral-700 @error('name') border-error @enderror" />
          @error('name')
            <p class="label text-error text-xs text-red-500 font-medium mt-1">{{ $message }}</p>
          @enderror
        </fieldset>

        <div class="card-actions justify-end mt-2">
          <a href="{{ route('categories.index') }}" class="btn btn-ghost">Annuler</a>
          <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>
</section>
@endsection
