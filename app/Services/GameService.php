<?php

namespace App\Services;

use App\Models\Game;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

class GameService
{
    /**
     * Create a new game, sync its platforms, and enforce unique featured status.
     */
    public function create(array $data, ?UploadedFile $cover = null): Game
    {
        $data = $this->handleCoverUpload($data, $cover);
        $game = Game::create(Arr::except($data, ['platform_ids', 'cover']));

        return $this->syncRelationsAndFeatured($game, $data);
    }

    /**
     * Update an existing game, sync its platforms, and enforce unique featured status.
     */
    public function update(Game $game, array $data, ?UploadedFile $cover = null): Game
    {
        $oldCover = $game->cover_url;

        $data = $this->handleCoverUpload($data, $cover);
        $game->update(Arr::except($data, ['platform_ids', 'cover']));

        if ($oldCover !== $game->cover_url) {
            $this->deleteUploadedCover($oldCover);
        }

        return $this->syncRelationsAndFeatured($game, $data);
    }

    /**
     * Delete a game, its platform links and its uploaded cover file.
     */
    public function delete(Game $game): void
    {
        $game->platforms()->detach();
        $game->delete();

        $this->deleteUploadedCover($game->cover_url);
    }

    /**
     * Remove a cover file from the public disk if it was uploaded (not an external URL).
     */
    private function deleteUploadedCover(?string $coverUrl): void
    {
        if ($coverUrl && str_starts_with($coverUrl, '/storage/covers/')) {
            Storage::disk('public')->delete(substr($coverUrl, strlen('/storage/')));
        }
    }

    /**
     * Store uploaded cover image if provided and set cover_url.
     */
    private function handleCoverUpload(array $data, ?UploadedFile $cover): array
    {
        if ($cover) {
            $path = $cover->store('covers', 'public');
            $data['cover_url'] = '/storage/' . $path;
        }

        return $data;
    }

    /**
     * Sync platform relations and ensure at most one game is featured.
     */
    private function syncRelationsAndFeatured(Game $game, array $data): Game
    {
        $game->platforms()->sync($data['platform_ids'] ?? []);

        if (! empty($data['featured'])) {
            Game::where('id', '!=', $game->id)->update(['featured' => false]);
        }

        return $game;
    }
}
