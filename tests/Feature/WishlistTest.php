<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Séance 6 (Parties A et B) : wishlist de l'utilisateur connecté, en base (table game_user).
 */
class WishlistTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_see_or_change_a_wishlist(): void
    {
        $game = Game::factory()->create();

        $this->get(route('wishlist'))->assertRedirect(route('login'));
        $this->post(route('wishlist.store', $game))->assertRedirect(route('login'));
        $this->delete(route('wishlist.destroy', $game))->assertRedirect(route('login'));

        $this->assertDatabaseCount('game_user', 0);
    }

    public function test_user_can_add_a_game_to_their_wishlist(): void
    {
        $user = User::factory()->create();
        $game = Game::factory()->create();

        $this->actingAs($user)
            ->from(route('games.show', $game))
            ->post(route('wishlist.store', $game))
            ->assertRedirect(route('games.show', $game))
            ->assertSessionHas('success');

        $this->assertTrue($user->wishlist()->whereKey($game->id)->exists());
    }

    public function test_adding_the_same_game_twice_does_not_duplicate_it(): void
    {
        $user = User::factory()->create();
        $game = Game::factory()->create();

        $this->actingAs($user)->post(route('wishlist.store', $game));
        $this->actingAs($user)->post(route('wishlist.store', $game))->assertSessionHasNoErrors();

        $this->assertDatabaseCount('game_user', 1);
    }

    public function test_adding_an_unknown_game_returns_404(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/wishlist/999')
            ->assertNotFound();
    }

    public function test_user_can_remove_a_game_from_their_wishlist(): void
    {
        $user = User::factory()->create();
        $game = Game::factory()->create();
        $user->wishlist()->attach($game);

        $this->actingAs($user)
            ->from(route('wishlist'))
            ->delete(route('wishlist.destroy', $game))
            ->assertRedirect(route('wishlist'));

        $this->assertDatabaseCount('game_user', 0);
    }

    public function test_wishlist_page_only_lists_the_users_own_games(): void
    {
        [$mine, $theirs] = Game::factory()->count(2)->create();
        $user = User::factory()->create();
        $other = User::factory()->create();
        $user->wishlist()->attach($mine);
        $other->wishlist()->attach($theirs);

        $this->actingAs($user)
            ->get(route('wishlist'))
            ->assertOk()
            ->assertSee($mine->title)
            ->assertDontSee($theirs->title);
    }

    public function test_empty_wishlist_shows_the_empty_state(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('wishlist'))
            ->assertOk()
            ->assertSee('Votre liste est vide');
    }

    public function test_game_page_shows_badge_once_the_game_is_in_the_wishlist(): void
    {
        $user = User::factory()->create();
        $game = Game::factory()->create();

        $this->actingAs($user)->get(route('games.show', $game))
            ->assertSee('Ajouter à ma wishlist')
            ->assertDontSee('Dans votre wishlist');

        $user->wishlist()->attach($game);

        // fresh() : l'utilisateur garde sinon en mémoire la wishlist chargée à la requête précédente.
        $this->actingAs($user->fresh())->get(route('games.show', $game))
            ->assertSee('Dans votre wishlist')
            ->assertDontSee('Ajouter à ma wishlist');
    }
}
