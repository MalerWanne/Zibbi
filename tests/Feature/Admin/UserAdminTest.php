<?php

namespace Tests\Feature\Admin;

use App\Enums\Rank;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserAdminTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create(['username' => 'Chef']);
        $this->actingAs($this->admin);
    }

    public function test_search_finds_by_name_and_email(): void
    {
        User::factory()->create(['username' => 'Mira', 'email' => 'mira@example.com']);
        User::factory()->create(['username' => 'Jonas', 'email' => 'jonas@beispiel.de']);

        $this->get('/admin/nutzer?q=mir')->assertOk()->assertSee('Mira')->assertDontSee('Jonas');
        $this->get('/admin/nutzer?q=beispiel.de')->assertSee('Jonas')->assertDontSee('Mira');
        $this->get('/admin/nutzer')->assertSee('Mira')->assertSee('Jonas');
    }

    public function test_search_treats_wildcards_literally(): void
    {
        User::factory()->create(['username' => 'Mira']);

        $this->get('/admin/nutzer?q=%25')->assertOk()->assertDontSee('Mira');
        $this->get('/admin/nutzer?q=_ira')->assertOk()->assertDontSee('Mira');
    }

    public function test_admin_can_change_rank(): void
    {
        $user = User::factory()->create();

        $this->put("/admin/nutzer/{$user->username}/rang", ['rank' => 'moderator'])->assertSessionHasNoErrors();
        $this->assertSame(Rank::Moderator, $user->fresh()->rank);

        $this->put("/admin/nutzer/{$user->username}/rang", ['rank' => 'kaiser'])->assertSessionHasErrors('rank');
        $this->assertSame(Rank::Moderator, $user->fresh()->rank);
    }

    public function test_admin_can_ban_and_unban(): void
    {
        $user = User::factory()->create();

        $this->post("/admin/nutzer/{$user->username}/sperren")->assertSessionHasNoErrors();
        $this->assertTrue($user->fresh()->isBanned());

        $this->post("/admin/nutzer/{$user->username}/entsperren")->assertSessionHasNoErrors();
        $this->assertFalse($user->fresh()->isBanned());
    }

    public function test_admin_cannot_ban_or_demote_themselves(): void
    {
        $this->post('/admin/nutzer/Chef/sperren')->assertSessionHasErrors();
        $this->put('/admin/nutzer/Chef/rang', ['rank' => 'member'])->assertSessionHasErrors();

        $this->admin->refresh();
        $this->assertFalse($this->admin->isBanned());
        $this->assertTrue($this->admin->isAdmin());
    }
}
