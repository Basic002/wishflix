<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Game;
use App\Models\Platform;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * CRUD des jeux et des catégories par un administrateur.
 */
class GameManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
    }

    /**
     * Données valides d'un jeu, surchargeables.
     *
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function gameData(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Jeu de test',
            'synopsis' => 'Un synopsis de test.',
            'release_year' => 2024,
            'rating' => 4.5,
            'playtime_hours' => 30,
            'cover_url' => 'https://example.com/jaquette.jpg',
            'status' => 'released',
            'category_id' => Category::factory()->create()->id,
            'featured' => 0,
        ], $overrides);
    }

    public function test_admin_can_create_a_game_with_platforms(): void
    {
        $platforms = Platform::factory()->count(2)->create();

        $response = $this->actingAs($this->admin)->post(route('games.store'), $this->gameData([
            'platform_ids' => $platforms->pluck('id')->all(),
        ]));

        $game = Game::where('title', 'Jeu de test')->firstOrFail();
        $response->assertRedirect(route('games.show', $game))->assertSessionHas('success');
        $this->assertEqualsCanonicalizing($platforms->pluck('id')->all(), $game->platforms->pluck('id')->all());
    }

    public function test_admin_can_update_a_game(): void
    {
        $game = Game::factory()->create();

        $this->actingAs($this->admin)
            ->put(route('games.update', $game), $this->gameData(['title' => 'Titre modifié']))
            ->assertRedirect(route('games.show', $game));

        $this->assertSame('Titre modifié', $game->fresh()->title);
    }

    public function test_admin_can_delete_a_game(): void
    {
        $game = Game::factory()->create();

        $this->actingAs($this->admin)
            ->delete(route('games.destroy', $game))
            ->assertRedirect(route('home'));

        $this->assertModelMissing($game);
    }

    public function test_invalid_game_shows_french_errors(): void
    {
        $this->actingAs($this->admin)
            ->from(route('games.create'))
            ->post(route('games.store'), $this->gameData([
                'title' => '',
                'rating' => 9,
                'status' => 'inconnu',
                'category_id' => 999,
            ]))
            ->assertRedirect(route('games.create'))
            ->assertSessionHasErrors([
                'title' => 'Le champ titre est obligatoire.',
                'rating' => 'Le champ note doit être compris entre 0 et 5.',
                'status' => "La valeur sélectionnée pour statut n'est pas valide.",
                'category_id' => "La valeur sélectionnée pour catégorie n'existe pas.",
            ]);

        $this->assertDatabaseCount('games', 0);
    }

    public function test_cover_url_must_be_http_or_local_upload(): void
    {
        foreach (['javascript:alert(1)', 'ftp://example.com/a.jpg', '/storage/covers/../../.env'] as $badUrl) {
            $this->actingAs($this->admin)
                ->post(route('games.store'), $this->gameData(['cover_url' => $badUrl]))
                ->assertSessionHasErrors('cover_url');
        }

        $this->actingAs($this->admin)
            ->post(route('games.store'), $this->gameData(['cover_url' => '/storage/covers/jaquette.jpg']))
            ->assertSessionHasNoErrors();
    }

    public function test_is_admin_cannot_be_set_by_mass_assignment(): void
    {
        $user = User::create([
            'name' => 'Pirate',
            'email' => 'pirate@example.com',
            'password' => 'motdepasse123',
            'is_admin' => true,
        ]);

        $this->assertFalse($user->fresh()->is_admin);
    }

    public function test_category_with_games_cannot_be_deleted(): void
    {
        $game = Game::factory()->create();

        $this->actingAs($this->admin)
            ->delete(route('categories.destroy', $game->category))
            ->assertRedirect(route('categories.index'))
            ->assertSessionHas('error');

        $this->assertModelExists($game->category);
    }

    public function test_admin_can_create_and_delete_an_empty_category(): void
    {
        $this->actingAs($this->admin)
            ->post(route('categories.store'), ['name' => 'Puzzle'])
            ->assertRedirect(route('categories.index'));

        $category = Category::where('name', 'Puzzle')->firstOrFail();

        $this->actingAs($this->admin)
            ->delete(route('categories.destroy', $category))
            ->assertSessionHas('success');

        $this->assertModelMissing($category);
    }
}
