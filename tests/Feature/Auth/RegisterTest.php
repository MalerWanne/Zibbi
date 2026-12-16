<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'username' => 'Tobi_01',
            'email' => 'tobi@example.com',
            'password' => 'geheim123',
            'password_confirmation' => 'geheim123',
        ], $overrides);
    }

    public function test_register_page_is_shown(): void
    {
        $this->get('/registrieren')->assertOk()->assertSee('Registrieren');
    }

    public function test_valid_registration_creates_user_and_logs_in(): void
    {
        $this->post('/registrieren', $this->payload())->assertRedirect(route('home'));

        $user = User::where('username', 'Tobi_01')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame('geheim123', $user->password);
    }

    public static function invalidUsernames(): array
    {
        return [
            'zu kurz' => ['ab'],
            'zu lang' => [str_repeat('a', 21)],
            'leerzeichen' => ['to bi'],
            'sonderzeichen' => ['tobi!'],
            'html' => ['<b>tobi</b>'],
            'umlaut' => ['töbi'],
            'leer' => [''],
        ];
    }

    #[DataProvider('invalidUsernames')]
    public function test_invalid_usernames_are_rejected(string $username): void
    {
        $this->post('/registrieren', $this->payload(['username' => $username]))
            ->assertSessionHasErrors('username');

        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_username_is_unique_regardless_of_case(): void
    {
        User::factory()->create(['username' => 'Tobi']);

        $this->post('/registrieren', $this->payload(['username' => 'tobi']))
            ->assertSessionHasErrors('username');

        $this->assertDatabaseCount('users', 1);
    }

    public function test_email_is_unique_regardless_of_case(): void
    {
        User::factory()->create(['email' => 'tobi@example.com']);

        $this->post('/registrieren', $this->payload(['email' => 'TOBI@example.com']))
            ->assertSessionHasErrors('email');
    }

    public function test_password_must_be_eight_characters_and_confirmed(): void
    {
        $this->post('/registrieren', $this->payload(['password' => 'kurz123', 'password_confirmation' => 'kurz123']))
            ->assertSessionHasErrors('password');

        $this->post('/registrieren', $this->payload(['password_confirmation' => 'anders123']))
            ->assertSessionHasErrors('password');

        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_cannot_set_rank(): void
    {
        $this->post('/registrieren', $this->payload(['rank' => 'admin', 'points' => 500]));

        $user = User::firstOrFail();
        $this->assertFalse($user->isAdmin());
        $this->assertSame(0, $user->points);
    }

    public function test_logged_in_user_is_redirected_away_from_register(): void
    {
        $this->actingAs(User::factory()->create())->get('/registrieren')->assertRedirect(route('home'));
    }
}
