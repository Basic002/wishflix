<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Game;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pages publiques (catalogue, fiche, pagination) et comptes (inscription, connexion démo).
 */
class CatalogueTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_lists_games(): void
    {
        $games = Game::factory()->count(3)->create();
        Game::factory()->featured()->create(['title' => 'Jeu à la une']);

        $response = $this->get(route('home'))->assertOk()->assertSee('Jeu à la une');

        foreach ($games as $game) {
            $response->assertSee($game->title);
        }
    }

    public function test_home_works_with_an_empty_catalogue(): void
    {
        $this->get(route('home'))->assertOk();
    }

    public function test_search_filters_the_catalogue_by_title(): void
    {
        Game::factory()->create(['title' => 'Zelda Breath']);
        Game::factory()->create(['title' => 'Mario Kart']);

        $this->get(route('home', ['search' => 'zelda']))
            ->assertOk()
            ->assertViewHas('games', fn ($games) => $games->pluck('title')->all() === ['Zelda Breath']);
    }

    public function test_category_filter_keeps_only_that_category(): void
    {
        $rpg = Category::factory()->create(['name' => 'RPG']);
        Game::factory()->for($rpg)->create(['title' => 'Jeu RPG']);
        Game::factory()->create(['title' => 'Jeu ailleurs']);

        $this->get(route('home', ['category' => $rpg->id]))
            ->assertOk()
            ->assertViewHas('games', fn ($games) => $games->pluck('title')->all() === ['Jeu RPG']);
    }

    public function test_catalogue_is_paginated_by_nine_with_french_labels(): void
    {
        // Une seule catégorie : CategoryFactory tire des noms uniques dans une liste courte.
        Game::factory()->count(20)->for(Category::factory())->create();

        $this->get(route('home', ['page' => 2]))
            ->assertOk()
            ->assertViewHas('games', fn ($games) => $games->count() === 9 && $games->currentPage() === 2)
            ->assertSee('Affichage de')
            ->assertSee('résultats');
    }

    public function test_game_page_and_404(): void
    {
        $game = Game::factory()->create();

        $this->get(route('games.show', $game))->assertOk()->assertSee($game->title);
        $this->get('/game/999')->assertNotFound()->assertSee('404');
        $this->get('/game/abc')->assertNotFound();
    }

    public function test_registered_user_is_never_admin(): void
    {
        $this->post(route('register'), [
            'name' => 'Nouveau joueur',
            'email' => 'nouveau@example.com',
            'password' => 'motdepasse123',
            'password_confirmation' => 'motdepasse123',
            'is_admin' => 1,
        ])->assertRedirect(route('home'));

        $user = User::where('email', 'nouveau@example.com')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertFalse($user->is_admin);
        $this->get(route('games.create'))->assertForbidden();
    }

    public function test_register_button_is_only_shown_to_guests(): void
    {
        // false : le texte est comparé tel quel (l'apostrophe n'est pas échappée dans la vue).
        $this->get(route('home'))->assertSee("S'inscrire", false);

        $this->actingAs(User::factory()->create())
            ->get(route('home'))
            ->assertDontSee("S'inscrire", false);
    }

    public function test_demo_login_signs_in_the_demo_account(): void
    {
        $demo = User::factory()->create(['email' => 'demo@wishflix.com']);

        $this->post(route('login.demo'))->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($demo);
    }

    public function test_wrong_password_shows_a_french_error(): void
    {
        $user = User::factory()->create();

        $this->from(route('login'))
            ->post(route('login'), ['email' => $user->email, 'password' => 'mauvais'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'Ces identifiants ne correspondent à aucun compte.']);

        $this->assertGuest();
    }
}
