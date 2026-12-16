<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Foundation\Http\Events\RequestHandled;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use RuntimeException;
use Tests\TestCase;

/**
 * Tests zu den Befunden der abschließenden Code-Prüfung.
 */
class HardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_search_sql_contains_no_backslash_escape(): void
    {
        // MariaDB liest '\' als unvollständige Zeichenkette; SQLite nicht.
        User::factory()->create(['username' => 'Mira']);
        User::factory()->create(['username' => 'Wow_100', 'email' => 'wow!cool@example.com']);
        $this->actingAs(User::factory()->admin()->create(['username' => 'Chef']));

        DB::enableQueryLog();
        $this->get('/admin/nutzer?q=_ira')->assertOk()->assertDontSee('Mira');
        $this->get('/admin/nutzer?q=w_1')->assertOk()->assertSee('Wow_100');
        $this->get('/admin/nutzer?q=wow!c')->assertOk()->assertSee('Wow_100');
        $this->get('/admin/nutzer?q=!')->assertOk()->assertSee('Wow_100')->assertDontSee('Mira');

        foreach (DB::getQueryLog() as $entry) {
            $this->assertStringNotContainsString('\\', $entry['query']);
        }
    }

    public function test_mail_failure_does_not_reveal_that_the_email_exists(): void
    {
        User::factory()->create(['email' => 'tobi@example.com']);
        Notification::partialMock()->shouldReceive('send')->andThrow(new RuntimeException('SMTP kaputt'));

        $this->from('/passwort-vergessen')
            ->post('/passwort-vergessen', ['email' => 'tobi@example.com'])
            ->assertRedirect('/passwort-vergessen')
            ->assertSessionHas('status', __('passwords.sent'));
    }

    public function test_reset_mail_is_sent_after_the_response_was_built(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'tobi@example.com']);

        $sentWhenResponseWasReady = null;
        Event::listen(RequestHandled::class, function () use (&$sentWhenResponseWasReady, $user): void {
            $sentWhenResponseWasReady = Notification::sent($user, ResetPasswordNotification::class)->isNotEmpty();
        });

        $this->post('/passwort-vergessen', ['email' => 'tobi@example.com'])->assertRedirect();

        $this->assertFalse($sentWhenResponseWasReady, 'Die Mail darf die Antwort nicht verzögern.');
        Notification::assertSentTo($user, ResetPasswordNotification::class);
    }

    public function test_other_sessions_are_logged_out_when_the_password_changes_elsewhere(): void
    {
        $user = User::factory()->create(['username' => 'Tobi']);
        $this->post('/login', ['login' => 'Tobi', 'password' => 'password']);
        $this->get('/start')->assertOk();

        // Passwort wird in einem anderen Browser geändert oder zurückgesetzt.
        User::find($user->id)->forceFill(['password' => 'ganzNeu12345'])->save();
        Auth::forgetGuards(); // wie bei einer neuen Anfrage: Nutzer frisch aus der Sitzung laden

        $this->get('/start')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_changing_own_password_keeps_this_session_and_rotates_remember_token(): void
    {
        $user = User::factory()->create();
        $oldToken = $user->remember_token;
        $this->actingAs($user)->get('/start')->assertOk();

        $this->put('/einstellungen/passwort', [
            'current_password' => 'password',
            'password' => 'neuesPasswort1',
            'password_confirmation' => 'neuesPasswort1',
        ])->assertSessionHasNoErrors();

        $this->get('/start')->assertOk();
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($oldToken, $user->fresh()->remember_token);
    }

    public function test_login_is_limited_per_ip_across_usernames(): void
    {
        for ($i = 0; $i < 20; $i++) {
            $this->post('/login', ['login' => "name{$i}", 'password' => 'falsch123'])->assertStatus(302);
        }

        $this->post('/login', ['login' => 'name21', 'password' => 'falsch123'])->assertStatus(429);
    }

    public function test_wrong_game_secrets_are_rate_limited(): void
    {
        config(['zibbi.game_server_secret' => 'richtig-0123456789']);

        for ($i = 0; $i < 120; $i++) {
            $this->postJson('/api/game/tickets/redeem', ['ticket' => 'x'], ['X-Game-Secret' => "falsch{$i}"])->assertForbidden();
        }

        $this->postJson('/api/game/tickets/redeem', ['ticket' => 'x'], ['X-Game-Secret' => 'falsch'])->assertStatus(429);
    }
}
