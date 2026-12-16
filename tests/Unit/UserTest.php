<?php

namespace Tests\Unit;

use App\Enums\Rank;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_username_lower_is_set_on_save(): void
    {
        $user = User::factory()->create(['username' => 'TobiTest']);

        $this->assertSame('tobitest', $user->fresh()->username_lower);
    }

    public function test_rank_is_cast_and_defaults_to_member(): void
    {
        $user = User::factory()->create()->fresh();

        $this->assertSame(Rank::Member, $user->rank);
        $this->assertFalse($user->isAdmin());
        $this->assertTrue(User::factory()->admin()->create()->isAdmin());
    }

    public function test_is_banned(): void
    {
        $this->assertFalse(User::factory()->create()->isBanned());
        $this->assertTrue(User::factory()->banned()->create()->isBanned());
    }

    public function test_privileged_fields_are_not_mass_assignable(): void
    {
        $user = User::create([
            'username' => 'Schlau',
            'email' => 'schlau@example.com',
            'password' => 'geheim123',
            'rank' => 'admin',
            'points' => 9999,
            'online' => true,
            'banned_at' => now(),
        ])->fresh();

        $this->assertSame(Rank::Member, $user->rank);
        $this->assertSame(0, $user->points);
        $this->assertFalse($user->online);
        $this->assertNull($user->banned_at);
    }

    public function test_rank_labels_are_german(): void
    {
        $this->assertSame('Mitglied', Rank::Member->label());
        $this->assertSame('Moderator', Rank::Moderator->label());
        $this->assertSame('Admin', Rank::Admin->label());
    }
}
