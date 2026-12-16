<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RankingTest extends TestCase
{
    use RefreshDatabase;

    private function userWithPoints(string $name, int $points, bool $banned = false): User
    {
        $user = User::factory()->create(['username' => $name]);
        $user->forceFill(['points' => $points, 'banned_at' => $banned ? now() : null])->save();

        return $user;
    }

    public function test_ranking_is_sorted_by_points_and_excludes_banned(): void
    {
        $viewer = $this->userWithPoints('Zuschauer', 5);
        $this->userWithPoints('Silber', 200);
        $this->userWithPoints('Gold', 900);
        $this->userWithPoints('Schummler', 5000, banned: true);

        $this->actingAs($viewer)->get('/rangliste')
            ->assertOk()
            ->assertSeeInOrder(['Gold', 'Silber', 'Zuschauer'])
            ->assertDontSee('Schummler');
    }

    public function test_ranking_shows_at_most_fifty(): void
    {
        User::factory()->count(55)->create();

        $this->actingAs(User::first())->get('/rangliste')
            ->assertViewHas('users', fn ($users) => $users->count() === 50);
    }

    public function test_ranking_requires_login(): void
    {
        $this->get('/rangliste')->assertRedirect(route('login'));
    }
}
