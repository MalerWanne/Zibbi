<?php

namespace Tests\Feature\Admin;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_sent_to_login(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_members_and_moderators_are_forbidden_everywhere(): void
    {
        $target = User::factory()->create();
        $article = Article::factory()->create();

        foreach ([User::factory()->create(), User::factory()->moderator()->create()] as $user) {
            $this->actingAs($user);
            $this->get('/admin')->assertForbidden();
            $this->get('/admin/news')->assertForbidden();
            $this->post('/admin/news', ['title' => 'x', 'teaser' => 'x', 'body' => 'x'])->assertForbidden();
            $this->delete("/admin/news/{$article->id}")->assertForbidden();
            $this->get('/admin/nutzer')->assertForbidden();
            $this->put("/admin/nutzer/{$target->username}/rang", ['rank' => 'admin'])->assertForbidden();
            $this->post("/admin/nutzer/{$target->username}/sperren")->assertForbidden();
        }

        $this->assertFalse($target->fresh()->isAdmin());
        $this->assertFalse($target->fresh()->isBanned());
        $this->assertDatabaseCount('articles', 1);
    }

    public function test_admin_sees_dashboard_and_admin_link(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/start')->assertSee(route('admin.dashboard'));
        $this->actingAs(User::factory()->create())->get('/start')->assertDontSee(route('admin.dashboard'));
    }
}
