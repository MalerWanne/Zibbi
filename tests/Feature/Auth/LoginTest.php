<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_with_username(): void
    {
        $user = User::factory()->create(['username' => 'Tobi']);

        $this->post('/login', ['login' => 'tobi', 'password' => 'password'])
            ->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_with_email(): void
    {
        $user = User::factory()->create(['email' => 'tobi@example.com']);

        $this->post('/login', ['login' => 'Tobi@Example.com', 'password' => 'password'])
            ->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_wrong_password_and_unknown_user_give_the_same_error(): void
    {
        User::factory()->create(['username' => 'Tobi']);

        $wrong = $this->post('/login', ['login' => 'Tobi', 'password' => 'falsch123']);
        $wrong->assertSessionHasErrors(['login' => 'Diese Zugangsdaten stimmen nicht.']);

        $unknown = $this->post('/login', ['login' => 'Niemand', 'password' => 'falsch123']);
        $unknown->assertSessionHasErrors(['login' => 'Diese Zugangsdaten stimmen nicht.']);

        $this->assertGuest();
    }

    public function test_login_is_throttled_after_five_failures(): void
    {
        User::factory()->create(['username' => 'Tobi']);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['login' => 'Tobi', 'password' => 'falsch123']);
        }

        $this->post('/login', ['login' => 'Tobi', 'password' => 'password'])
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_banned_user_cannot_log_in(): void
    {
        User::factory()->banned()->create(['username' => 'Boese']);

        $this->post('/login', ['login' => 'Boese', 'password' => 'password'])
            ->assertSessionHasErrors(['login' => 'Dein Konto ist gesperrt.']);

        $this->assertGuest();
    }

    public function test_banned_user_with_wrong_password_does_not_learn_about_ban(): void
    {
        User::factory()->banned()->create(['username' => 'Boese']);

        $this->post('/login', ['login' => 'Boese', 'password' => 'falsch123'])
            ->assertSessionHasErrors(['login' => 'Diese Zugangsdaten stimmen nicht.']);
    }

    public function test_user_banned_while_logged_in_is_logged_out_on_next_request(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $this->get(route('home'))->assertOk();

        $user->forceFill(['banned_at' => now()])->save();

        $this->get(route('home'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_logout(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/logout')->assertRedirect('/');

        $this->assertGuest();
    }

    public function test_logout_requires_post(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/logout')->assertStatus(405);
    }
}
