<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_shows_online_count_latest_news_and_calls_to_action(): void
    {
        User::factory()->count(3)->create()->each(fn (User $u) => $u->forceFill(['online' => true])->save());
        User::factory()->count(2)->create();
        foreach (['Eins', 'Zwei', 'Drei', 'Vier'] as $i => $title) {
            Article::factory()->create(['title' => "News {$title}", 'published_at' => now()->subDays(10 - $i)]);
        }

        $this->get('/')
            ->assertOk()
            ->assertViewHas('onlineCount', 3)
            ->assertSee(route('register'))
            ->assertSee(route('login'))
            ->assertSeeInOrder(['News Vier', 'News Drei', 'News Zwei'])
            ->assertDontSee('News Eins');
    }

    public function test_logged_in_user_is_sent_to_home(): void
    {
        $this->actingAs(User::factory()->create())->get('/')->assertRedirect(route('home'));
    }

    public function test_guest_is_sent_from_home_to_login(): void
    {
        $this->get('/start')->assertRedirect(route('login'));
    }

    public function test_home_greets_user_and_offers_play(): void
    {
        $user = User::factory()->create(['username' => 'Tobi']);

        $this->actingAs($user)->get('/start')
            ->assertOk()
            ->assertSee('Tobi')
            ->assertSee(route('play'));
    }
}
