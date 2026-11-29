@extends('layouts.app')

@section('title', 'Catégories — WishFlix')

@section('content')
<section class="max-w-3xl mx-auto px-4" style="padding-top: 7.5rem; padding-bottom: 5rem;">
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-white">Catégories</h1>
    <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm">Nouvelle catégorie</a>
  </div>

  <div class="overflow-x-auto rounded-box border border-neutral-800 bg-base-200 shadow-xl">
    <table class="table table-zebra">
      <thead>
        <tr class="border-b border-neutral-800 text-neutral-300">
          <th>Nom</th>
          <th>Jeux</th>
          <th class="text-right">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($categories as $category)
          <tr class="border-b border-neutral-800/60">
            <td class="font-medium text-white">{{ $category->name }}</td>
            <td class="text-neutral-400 text-sm">{{ $category->games_count }}</td>
            <td>
              <div class="flex justify-end gap-2">
                <a href="{{ route('categories.edit', $category) }}" class="btn btn-xs btn-outline border-neutral-700 hover:border-white text-white">Modifier</a>
                <form method="POST" action="{{ route('categories.destroy', $category) }}" class="inline m-0">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-xs btn-error" onclick="return confirm('Confirmer la suppression de cette catégorie ?')">Supprimer</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="3" class="text-center opacity-60 py-6">Aucune catégorie</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>
@endsection
