<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_endpoint_responds(): void
    {
        $this->get('/up')->assertOk();
    }

    public function test_application_speaks_german(): void
    {
        $this->assertSame('de', app()->getLocale());
        $this->assertSame('Dein Konto ist gesperrt.', __('auth.banned'));
    }

    public function test_unknown_page_shows_german_404_page(): void
    {
        $this->get('/gibt-es-nicht')
            ->assertNotFound()
            ->assertSee('Seite nicht gefunden')
            ->assertSee('Zur Startseite');
    }

    public function test_forbidden_page_is_german(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin')
            ->assertForbidden()
            ->assertSee('Kein Zutritt');
    }
}
