<?php

namespace App\Services;

use App\Models\Game;
use Illuminate\Support\Arr;

class GameService
{
    /**
     * Create a new game, sync its platforms, and enforce unique featured status.
     */
    public function create(array $data): Game
    {
        $game = Game::create(Arr::except($data, 'platform_ids'));

        return $this->syncRelationsAndFeatured($game, $data);
    }

    /**
     * Update an existing game, sync its platforms, and enforce unique featured status.
     */
    public function update(Game $game, array $data): Game
    {
        $game->update(Arr::except($data, 'platform_ids'));

        return $this->syncRelationsAndFeatured($game, $data);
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
