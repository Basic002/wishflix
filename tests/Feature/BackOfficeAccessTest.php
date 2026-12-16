<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Game;
use App\Models\Platform;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Séance 6 (Partie A + bonus 2 et 3) : le back-office est réservé aux administrateurs.
 * Invité -> /login, joueur -> 403, admin -> accès.
 */
class BackOfficeAccessTest extends TestCase
{
    use RefreshDatabase;

    private Game $game;

    private Category $category;

    private Platform $platform;

    protected function setUp(): void
    {
        parent::setUp();

        $this->game = Game::factory()->create();
        $this->category = $this->game->category;
        $this->platform = Platform::factory()->create();
    }

    /**
     * Pages GET du back-office, avec le paramètre de route éventuel.
     *
     * @return array<string, array{string, string|null}>
     */
    public static function backOfficePages(): array
    {
        return [
            'création de jeu' => ['games.create', null],
            'édition de jeu' => ['games.edit', 'game'],
            'liste des catégories' => ['categories.index', null],
            'création de catégorie' => ['categories.create', null],
            'édition de catégorie' => ['categories.edit', 'category'],
            'liste des plateformes' => ['platforms.index', null],
            'création de plateforme' => ['platforms.create', null],
            'édition de plateforme' => ['platforms.edit', 'platform'],
        ];
    }

    private function url(string $route, ?string $parameter): string
    {
        return $parameter ? route($route, $this->{$parameter}) : route($route);
    }

    #[DataProvider('backOfficePages')]
    public function test_guest_is_redirected_to_login(string $route, ?string $parameter): void
    {
        $this->get($this->url($route, $parameter))->assertRedirect(route('login'));
    }

    #[DataProvider('backOfficePages')]
    public function test_player_gets_forbidden(string $route, ?string $parameter): void
    {
        $this->actingAs(User::factory()->create())
            ->get($this->url($route, $parameter))
            ->assertForbidden();
    }

    #[DataProvider('backOfficePages')]
    public function test_admin_can_open_page(string $route, ?string $parameter): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get($this->url($route, $parameter))
            ->assertOk();
    }

    public function test_forbidden_page_uses_wishflix_layout(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('games.create'))
            ->assertForbidden()
            ->assertSee('Accès refusé (403)')
            ->assertSee('Retour au catalogue');
    }

    public function test_player_cannot_create_update_or_delete_a_game_by_forging_requests(): void
    {
        $player = User::factory()->create();
        $title = $this->game->title;

        $this->actingAs($player)->post(route('games.store'), ['title' => 'Jeu pirate'])->assertForbidden();
        $this->actingAs($player)->put(route('games.update', $this->game), ['title' => 'Titre pirate'])->assertForbidden();
        $this->actingAs($player)->delete(route('games.destroy', $this->game))->assertForbidden();

        $this->assertDatabaseMissing('games', ['title' => 'Jeu pirate']);
        $this->assertDatabaseHas('games', ['id' => $this->game->id, 'title' => $title]);
    }

    public function test_player_cannot_manage_categories_or_platforms(): void
    {
        $player = User::factory()->create();

        $this->actingAs($player)->post(route('categories.store'), ['name' => 'Pirate'])->assertForbidden();
        $this->actingAs($player)->delete(route('categories.destroy', $this->category))->assertForbidden();
        $this->actingAs($player)->post(route('platforms.store'), ['name' => 'Pirate'])->assertForbidden();
        $this->actingAs($player)->delete(route('platforms.destroy', $this->platform))->assertForbidden();

        $this->assertDatabaseMissing('categories', ['name' => 'Pirate']);
        $this->assertDatabaseMissing('platforms', ['name' => 'Pirate']);
        $this->assertModelExists($this->category);
        $this->assertModelExists($this->platform);
    }

    public function test_admin_links_are_only_shown_to_admins(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('games.show', $this->game))
            ->assertDontSee('Nouveau jeu')
            ->assertDontSee(route('games.edit', $this->game));

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('games.show', $this->game))
            ->assertSee('Nouveau jeu')
            ->assertSee(route('games.edit', $this->game));
    }
}
