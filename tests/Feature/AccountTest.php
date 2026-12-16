<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('account.edit'))->assertRedirect(route('login'));
        $this->patch(route('account.update'))->assertRedirect(route('login'));
        $this->delete(route('account.destroy'))->assertRedirect(route('login'));
    }

    public function test_account_page_shows_the_user_information(): void
    {
        $user = User::factory()->create(['name' => 'Joueur test', 'email' => 'joueur@example.com']);

        $this->actingAs($user)
            ->get(route('account.edit'))
            ->assertOk()
            ->assertSee('Mon compte')
            ->assertSee('Joueur test')
            ->assertSee('joueur@example.com')
            ->assertDontSee('Administrateur');
    }

    public function test_nav_links_to_the_account_page(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('home'))
            ->assertSee(route('account.edit'));
    }

    public function test_user_can_update_name_and_email(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->patch(route('account.update'), ['name' => 'Nouveau nom', 'email' => 'nouveau@example.com'])
            ->assertRedirect(route('account.edit'))
            ->assertSessionHas('success');

        $user->refresh();
        $this->assertSame('Nouveau nom', $user->name);
        $this->assertSame('nouveau@example.com', $user->email);
    }

    public function test_user_can_keep_their_own_email(): void
    {
        $user = User::factory()->create(['email' => 'moi@example.com']);

        $this->actingAs($user)
            ->patch(route('account.update'), ['name' => 'Autre nom', 'email' => 'moi@example.com'])
            ->assertSessionHasNoErrors();
    }

    public function test_email_of_another_account_is_refused(): void
    {
        User::factory()->create(['email' => 'pris@example.com']);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('account.edit'))
            ->patch(route('account.update'), ['name' => 'Nom', 'email' => 'pris@example.com'])
            ->assertRedirect(route('account.edit'))
            ->assertSessionHasErrors(['email' => 'Un compte existe déjà avec cette adresse e-mail.']);
    }

    public function test_account_update_cannot_grant_admin_rights(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->patch(route('account.update'), ['name' => 'Nom', 'email' => $user->email, 'is_admin' => 1]);

        $this->assertFalse($user->fresh()->is_admin);
    }

    public function test_user_can_change_password_from_account_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('account.edit'))
            ->put(route('password.update'), [
                'current_password' => 'password',
                'password' => 'nouveau-mot-de-passe',
                'password_confirmation' => 'nouveau-mot-de-passe',
            ])
            ->assertRedirect(route('account.edit'))
            ->assertSessionHas('success', 'Votre mot de passe a été modifié.');

        $this->assertTrue(Hash::check('nouveau-mot-de-passe', $user->fresh()->password));
    }

    public function test_wrong_current_password_shows_a_french_error_on_the_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('account.edit'))
            ->put(route('password.update'), [
                'current_password' => 'mauvais',
                'password' => 'nouveau-mot-de-passe',
                'password_confirmation' => 'nouveau-mot-de-passe',
            ])
            ->assertSessionHasErrorsIn('updatePassword', ['current_password' => 'Le mot de passe est incorrect.']);

        $this->actingAs($user)
            ->from(route('account.edit'))
            ->followingRedirects()
            ->put(route('password.update'), ['current_password' => 'mauvais'])
            ->assertOk()
            ->assertSee('Le mot de passe est incorrect.');
    }

    public function test_user_can_delete_their_account_and_wishlist(): void
    {
        $user = User::factory()->create();
        $user->wishlist()->attach(Game::factory()->create());

        $this->actingAs($user)
            ->delete(route('account.destroy'), ['password' => 'password'])
            ->assertRedirect(route('home'))
            ->assertSessionHas('info', 'Votre compte a été supprimé.');

        $this->assertGuest();
        $this->assertModelMissing($user);
        $this->assertDatabaseCount('game_user', 0);
    }

    public function test_account_is_not_deleted_with_a_wrong_password(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('account.edit'))
            ->delete(route('account.destroy'), ['password' => 'mauvais'])
            ->assertRedirect(route('account.edit'))
            ->assertSessionHasErrorsIn('deleteAccount', 'password');

        $this->assertModelExists($user);
        $this->assertAuthenticatedAs($user);
    }

    public function test_last_admin_cannot_delete_their_account(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->delete(route('account.destroy'), ['password' => 'password'])
            ->assertRedirect(route('account.edit'))
            ->assertSessionHas('error');

        $this->assertModelExists($admin);
    }

    public function test_an_admin_can_delete_their_account_if_another_admin_remains(): void
    {
        User::factory()->admin()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->delete(route('account.destroy'), ['password' => 'password'])
            ->assertRedirect(route('home'));

        $this->assertModelMissing($admin);
    }
}
