<?php

namespace Tests\Feature;

use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_lists_only_published_articles_newest_first(): void
    {
        Article::factory()->create(['title' => 'Alte Neuigkeit', 'published_at' => now()->subDays(2)]);
        Article::factory()->create(['title' => 'Frische Neuigkeit', 'published_at' => now()->subHour()]);
        Article::factory()->unpublished()->create(['title' => 'Geheimer Entwurf']);
        Article::factory()->create(['title' => 'Kommt morgen', 'published_at' => now()->addDay()]);

        $this->get('/news')
            ->assertOk()
            ->assertSeeInOrder(['Frische Neuigkeit', 'Alte Neuigkeit'])
            ->assertDontSee('Geheimer Entwurf')
            ->assertDontSee('Kommt morgen');
    }

    public function test_published_article_is_shown(): void
    {
        $article = Article::factory()->create(['title' => 'Willkommen', 'body' => "Erste Zeile\nZweite Zeile"]);

        $this->get("/news/{$article->slug}")
            ->assertOk()
            ->assertSee('Willkommen')
            ->assertSee("Erste Zeile<br />\nZweite Zeile", false);
    }

    public function test_unpublished_article_is_not_found(): void
    {
        $article = Article::factory()->unpublished()->create();

        $this->get("/news/{$article->slug}")->assertNotFound();
    }

    public function test_html_in_article_is_escaped(): void
    {
        $article = Article::factory()->create([
            'title' => '<script>alert(1)</script>',
            'teaser' => '<img src=x onerror=alert(2)>',
            'body' => '<script>alert(3)</script>',
        ]);

        foreach (['/news', "/news/{$article->slug}"] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertDontSee('<script>alert', false)
                ->assertDontSee('<img src=x', false)
                ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
        }
    }

    public function test_index_paginates_ten_per_page(): void
    {
        Article::factory()->count(11)->create();

        $this->get('/news')->assertViewHas('articles', fn ($articles) => $articles->count() === 10);
        $this->get('/news?page=2')->assertViewHas('articles', fn ($articles) => $articles->count() === 1);
    }
}
