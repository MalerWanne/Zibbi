<?php

namespace Tests\Feature;

use Tests\TestCase;

class SmokeTest extends TestCase
{
    public function test_health_endpoint_responds(): void
    {
        $this->get('/up')->assertOk();
    }

    public function test_application_speaks_german(): void
    {
        $this->assertSame('de', app()->getLocale());
        $this->assertSame('Dein Konto ist gesperrt.', __('auth.banned'));
    }
}
