<?php

namespace Tests\Feature\Admin;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleAdminTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
        $this->actingAs($this->admin);
    }

    public function test_admin_can_create_published_article(): void
    {
        $this->post('/admin/news', [
            'title' => 'Zibbi öffnet!',
            'teaser' => 'Es geht los.',
            'body' => 'Willkommen in Zibbi.',
            'published' => '1',
        ])->assertRedirect(route('admin.news.index'));

        $article = Article::firstOrFail();
        $this->assertSame('zibbi-oeffnet', $article->slug);
        $this->assertSame($this->admin->id, $article->user_id);
        $this->assertNotNull($article->published_at);
        $this->get("/news/{$article->slug}")->assertOk();
    }

    public function test_article_without_publish_flag_stays_a_draft(): void
    {
        $this->post('/admin/news', ['title' => 'Entwurf', 'teaser' => 'x', 'body' => 'y']);

        $this->assertNull(Article::firstOrFail()->published_at);
    }

    public function test_duplicate_and_unsluggable_titles_get_unique_slugs(): void
    {
        foreach (['Update', 'Update', 'Update', '!!!', '???'] as $title) {
            $this->post('/admin/news', ['title' => $title, 'teaser' => 'x', 'body' => 'y'])->assertSessionHasNoErrors();
        }

        $slugs = Article::orderBy('id')->pluck('slug')->all();
        $this->assertSame(['update', 'update-2', 'update-3'], array_slice($slugs, 0, 3));
        $this->assertCount(5, array_unique($slugs));
        $this->assertNotContains('', $slugs);
    }

    public function test_validation(): void
    {
        $this->post('/admin/news', ['title' => '', 'teaser' => '', 'body' => ''])
            ->assertSessionHasErrors(['title', 'teaser', 'body']);
        $this->post('/admin/news', ['title' => str_repeat('a', 121), 'teaser' => str_repeat('a', 201), 'body' => 'x'])
            ->assertSessionHasErrors(['title', 'teaser']);
    }

    public function test_admin_can_update_article_keeping_slug_and_publish_date(): void
    {
        $article = Article::factory()->create(['title' => 'Alt', 'slug' => 'alt', 'published_at' => now()->subDay()]);
        $publishedAt = $article->published_at;

        $this->put("/admin/news/{$article->id}", [
            'title' => 'Neu', 'teaser' => 'Neuer Kurztext', 'body' => 'Neuer Text', 'published' => '1',
        ])->assertRedirect(route('admin.news.index'));

        $article->refresh();
        $this->assertSame('Neu', $article->title);
        $this->assertSame('alt', $article->slug);
        $this->assertTrue($publishedAt->equalTo($article->published_at));
    }

    public function test_admin_can_unpublish_and_delete(): void
    {
        $article = Article::factory()->create();

        $this->put("/admin/news/{$article->id}", ['title' => 'T', 'teaser' => 'K', 'body' => 'B']);
        $this->assertNull($article->fresh()->published_at);

        $this->delete("/admin/news/{$article->id}")->assertRedirect(route('admin.news.index'));
        $this->assertDatabaseCount('articles', 0);
    }

    public function test_admin_list_shows_drafts(): void
    {
        Article::factory()->unpublished()->create(['title' => 'Mein Entwurf']);

        $this->get('/admin/news')->assertOk()->assertSee('Mein Entwurf')->assertSee('Entwurf');
    }
}
