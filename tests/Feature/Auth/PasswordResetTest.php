<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_forgot_password_page_is_shown_and_linked_from_login(): void
    {
        $this->get('/login')->assertSee(route('password.request'));
        $this->get('/passwort-vergessen')->assertOk()->assertSee('Passwort vergessen');
    }

    public function test_known_email_receives_reset_notification(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'tobi@example.com']);

        $this->post('/passwort-vergessen', ['email' => 'TOBI@example.com'])
            ->assertSessionHas('status', __('passwords.sent'));

        Notification::assertSentTo($user, ResetPasswordNotification::class);
    }

    public function test_unknown_email_gets_identical_response_and_no_mail(): void
    {
        Notification::fake();
        User::factory()->create(['email' => 'tobi@example.com']);

        $known = $this->from('/passwort-vergessen')->post('/passwort-vergessen', ['email' => 'tobi@example.com']);
        $unknown = $this->from('/passwort-vergessen')->post('/passwort-vergessen', ['email' => 'niemand@example.com']);

        $unknown->assertSessionHasNoErrors();
        $unknown->assertSessionHas('status', __('passwords.sent'));
        $this->assertSame($known->headers->get('Location'), $unknown->headers->get('Location'));
        $this->assertSame($known->getStatusCode(), $unknown->getStatusCode());
        Notification::assertSentTimes(ResetPasswordNotification::class, 1);
    }

    public function test_banned_user_gets_no_reset_mail(): void
    {
        Notification::fake();
        User::factory()->banned()->create(['email' => 'boese@example.com']);

        $this->post('/passwort-vergessen', ['email' => 'boese@example.com'])
            ->assertSessionHas('status', __('passwords.sent'));

        Notification::assertNothingSent();
    }

    public function test_mail_is_german_and_links_to_reset_page(): void
    {
        $user = User::factory()->create(['username' => 'Tobi', 'email' => 'tobi@example.com']);

        $mail = (new ResetPasswordNotification('abc123'))->toMail($user);

        $this->assertSame('Zibbi – Passwort zurücksetzen', $mail->subject);
        $this->assertSame(route('password.reset', ['token' => 'abc123', 'email' => 'tobi@example.com']), $mail->actionUrl);
        $this->assertStringContainsString('60 Minuten', implode(' ', array_merge($mail->introLines, $mail->outroLines)));
    }

    public function test_reset_page_is_shown(): void
    {
        $this->get('/passwort-zuruecksetzen/abc123?email=tobi@example.com')
            ->assertOk()
            ->assertSee('abc123')
            ->assertSee('tobi@example.com');
    }

    public function test_password_can_be_reset_with_valid_token_once(): void
    {
        $user = User::factory()->create(['email' => 'tobi@example.com']);
        $token = Password::createToken($user);
        $payload = [
            'token' => $token,
            'email' => 'tobi@example.com',
            'password' => 'neuesPasswort1',
            'password_confirmation' => 'neuesPasswort1',
        ];

        $this->post('/passwort-zuruecksetzen', $payload)
            ->assertRedirect(route('login'))
            ->assertSessionHas('status', __('passwords.reset'));

        $this->assertTrue(Hash::check('neuesPasswort1', $user->fresh()->password));
        $this->post('/login', ['login' => 'tobi@example.com', 'password' => 'neuesPasswort1']);
        $this->assertAuthenticatedAs($user);
        $this->post('/logout');

        $payload['password'] = $payload['password_confirmation'] = 'nochEinPasswort2';
        $this->post('/passwort-zuruecksetzen', $payload)->assertSessionHasErrors('email');
        $this->assertTrue(Hash::check('neuesPasswort1', $user->fresh()->password));
    }

    public function test_wrong_token_is_rejected(): void
    {
        $user = User::factory()->create(['email' => 'tobi@example.com']);
        Password::createToken($user);

        $this->post('/passwort-zuruecksetzen', [
            'token' => 'falsch',
            'email' => 'tobi@example.com',
            'password' => 'neuesPasswort1',
            'password_confirmation' => 'neuesPasswort1',
        ])->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_expired_token_is_rejected(): void
    {
        $user = User::factory()->create(['email' => 'tobi@example.com']);
        $token = Password::createToken($user);

        $this->travel(61)->minutes();

        $this->post('/passwort-zuruecksetzen', [
            'token' => $token,
            'email' => 'tobi@example.com',
            'password' => 'neuesPasswort1',
            'password_confirmation' => 'neuesPasswort1',
        ])->assertSessionHasErrors('email');
    }

    public function test_new_password_must_be_valid(): void
    {
        $user = User::factory()->create(['email' => 'tobi@example.com']);
        $token = Password::createToken($user);

        $this->post('/passwort-zuruecksetzen', [
            'token' => $token,
            'email' => 'tobi@example.com',
            'password' => 'kurz',
            'password_confirmation' => 'kurz',
        ])->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_reset_requests_are_throttled(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/passwort-vergessen', ['email' => "nutzer{$i}@example.com"])->assertRedirect();
        }

        $this->post('/passwort-vergessen', ['email' => 'nutzer6@example.com'])->assertStatus(429);
    }
}
