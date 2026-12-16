<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MakeAdminCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_promotes_user_case_insensitively(): void
    {
        $user = User::factory()->create(['username' => 'Tobi']);

        $this->artisan('zibbi:make-admin', ['username' => 'tobi'])
            ->expectsOutputToContain('Tobi ist jetzt Admin.')
            ->assertExitCode(0);

        $this->assertTrue($user->fresh()->isAdmin());
    }

    public function test_command_fails_for_unknown_user(): void
    {
        $this->artisan('zibbi:make-admin', ['username' => 'niemand'])
            ->expectsOutputToContain('Kein Nutzer mit dem Namen „niemand“ gefunden.')
            ->assertExitCode(1);
    }
}
