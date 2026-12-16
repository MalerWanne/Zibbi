<?php

namespace Tests\Feature;

use App\Models\GameTicket;
use App\Models\User;
use App\Services\GameTicketService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GameTicketTest extends TestCase
{
    use RefreshDatabase;

    private const SECRET = 'test-geheimnis-0123456789';

    protected function setUp(): void
    {
        parent::setUp();
        config(['zibbi.game_server_secret' => self::SECRET]);
    }

    private function redeem(?string $ticket, ?string $secret = self::SECRET)
    {
        return $this->postJson('/api/game/tickets/redeem', ['ticket' => $ticket], $secret === null ? [] : ['X-Game-Secret' => $secret]);
    }

    public function test_ticket_is_forty_chars_and_only_stored_hashed(): void
    {
        $user = User::factory()->create();

        $ticket = app(GameTicketService::class)->issue($user);

        $this->assertMatchesRegularExpression('/\A[A-Za-z0-9]{40}\z/', $ticket);
        $this->assertDatabaseMissing('game_tickets', ['token_hash' => $ticket]);
        $this->assertDatabaseHas('game_tickets', ['token_hash' => hash('sha256', $ticket), 'user_id' => $user->id]);
    }

    public function test_issuing_replaces_older_tickets_of_the_same_user(): void
    {
        $user = User::factory()->create();
        $service = app(GameTicketService::class);

        $first = $service->issue($user);
        $second = $service->issue($user);

        $this->assertSame(1, GameTicket::count());
        $this->assertNull($service->redeem($first));
        $this->assertTrue($service->redeem($second)->is($user));
    }

    public function test_play_page_requires_login_and_embeds_a_ticket(): void
    {
        $this->get('/spielen')->assertRedirect(route('login'));

        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/spielen')->assertOk();

        $ticket = $response->viewData('ticket');
        $response->assertSee('data-ticket="'.$ticket.'"', false);
        $this->assertTrue(app(GameTicketService::class)->redeem($ticket)->is($user));
    }

    public function test_redeem_returns_user_data_once(): void
    {
        $user = User::factory()->moderator()->create(['username' => 'Mira', 'motto' => 'Hi', 'email' => 'mira@example.com']);
        $ticket = app(GameTicketService::class)->issue($user);

        $this->redeem($ticket)->assertOk()->assertExactJson([
            'id' => $user->id,
            'username' => 'Mira',
            'rank' => 'moderator',
            'motto' => 'Hi',
            'avatar_color' => User::DEFAULT_AVATAR_COLOR,
        ]);

        $this->redeem($ticket)->assertNotFound();
    }

    public function test_ticket_expires_after_sixty_seconds(): void
    {
        $service = app(GameTicketService::class);

        $ticket = $service->issue(User::factory()->create());
        $this->travel(59)->seconds();
        $this->redeem($ticket)->assertOk();

        $ticket = $service->issue(User::factory()->create());
        $this->travel(61)->seconds();
        $this->redeem($ticket)->assertNotFound();
    }

    public function test_ticket_of_banned_user_is_rejected(): void
    {
        $user = User::factory()->create();
        $ticket = app(GameTicketService::class)->issue($user);
        $user->forceFill(['banned_at' => now()])->save();

        $this->redeem($ticket)->assertNotFound();
    }

    public function test_unknown_malformed_or_missing_ticket_is_not_found_or_invalid(): void
    {
        $this->redeem('gibtsnicht')->assertNotFound();
        $this->redeem(str_repeat('a', 5000))->assertNotFound();
        $this->redeem(null)->assertStatus(422);
        $this->postJson('/api/game/tickets/redeem', ['ticket' => ['a', 'b']], ['X-Game-Secret' => self::SECRET])->assertStatus(422);
    }

    public function test_wrong_or_missing_secret_is_forbidden(): void
    {
        $ticket = app(GameTicketService::class)->issue(User::factory()->create());

        $this->redeem($ticket, 'falsch')->assertForbidden();
        $this->redeem($ticket, null)->assertForbidden();
        $this->redeem($ticket, '')->assertForbidden();

        // Das Ticket darf durch abgewiesene Versuche nicht verbraucht sein.
        $this->redeem($ticket)->assertOk();
    }

    public function test_unconfigured_secret_rejects_everything(): void
    {
        $ticket = app(GameTicketService::class)->issue(User::factory()->create());

        foreach (['', null] as $configured) {
            config(['zibbi.game_server_secret' => $configured]);
            $this->redeem($ticket, '')->assertForbidden();
            $this->redeem($ticket, null)->assertForbidden();
        }
    }
}
