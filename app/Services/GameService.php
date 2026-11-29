<?php

namespace App\Services;

use App\Models\Game;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;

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
        $data = $this->handleCoverUpload($data, $cover);
        $game->update(Arr::except($data, ['platform_ids', 'cover']));

        return $this->syncRelationsAndFeatured($game, $data);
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
