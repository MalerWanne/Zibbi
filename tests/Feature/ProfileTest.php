<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_shows_name_motto_and_rank(): void
    {
        $viewer = User::factory()->create();
        User::factory()->moderator()->create(['username' => 'Mira', 'motto' => 'Pixel für alle']);

        $this->actingAs($viewer)->get('/profil/mira')
            ->assertOk()
            ->assertSee('Mira')
            ->assertSee('Pixel für alle')
            ->assertSee('Moderator');
    }

    public function test_profile_never_shows_email(): void
    {
        $viewer = User::factory()->create();
        User::factory()->create(['username' => 'Mira', 'email' => 'mira@example.com']);

        $this->actingAs($viewer)->get('/profil/Mira')->assertDontSee('mira@example.com');
    }

    public function test_profile_requires_login_and_unknown_profile_is_404(): void
    {
        User::factory()->create(['username' => 'Mira']);

        $this->get('/profil/Mira')->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get('/profil/gibtsnicht')->assertNotFound();
    }

    public function test_user_can_update_motto_and_avatar_color(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put('/einstellungen', ['motto' => 'Neues Motto', 'avatar_color' => '#FF8800'])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('status');

        $user->refresh();
        $this->assertSame('Neues Motto', $user->motto);
        $this->assertSame('#ff8800', $user->avatar_color);
    }

    public function test_motto_may_be_empty_but_not_longer_than_eighty(): void
    {
        $user = User::factory()->create(['motto' => 'Alt']);

        $this->actingAs($user)->put('/einstellungen', ['motto' => '', 'avatar_color' => '#ff8800'])
            ->assertSessionHasNoErrors();
        $this->assertSame('', $user->fresh()->motto);

        $this->actingAs($user)->put('/einstellungen', ['motto' => str_repeat('ä', 81), 'avatar_color' => '#ff8800'])
            ->assertSessionHasErrors('motto');
        $this->actingAs($user)->put('/einstellungen', ['motto' => str_repeat('ä', 80), 'avatar_color' => '#ff8800'])
            ->assertSessionHasNoErrors();
    }

    public static function invalidColors(): array
    {
        return [['rot'], ['#fff'], ['#gggggg'], ['ff8800'], ['#ff8800;background:url(x)'], ['']];
    }

    #[DataProvider('invalidColors')]
    public function test_avatar_color_must_be_hex(string $color): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put('/einstellungen', ['motto' => 'x', 'avatar_color' => $color])
            ->assertSessionHasErrors('avatar_color');

        $this->assertSame(User::DEFAULT_AVATAR_COLOR, $user->fresh()->avatar_color);
    }

    public function test_settings_cannot_change_rank_points_or_username(): void
    {
        $user = User::factory()->create(['username' => 'Tobi']);

        $this->actingAs($user)->put('/einstellungen', [
            'motto' => 'x',
            'avatar_color' => '#ff8800',
            'rank' => 'admin',
            'points' => 9999,
            'username' => 'Chef',
            'banned_at' => null,
        ]);

        $user->refresh();
        $this->assertFalse($user->isAdmin());
        $this->assertSame(0, $user->points);
        $this->assertSame('Tobi', $user->username);
    }

    public function test_html_in_motto_is_escaped(): void
    {
        $user = User::factory()->create(['username' => 'Tobi', 'motto' => '<script>alert(1)</script>']);

        $this->actingAs($user)->get('/profil/Tobi')
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }

    public function test_user_can_change_password_with_current_password(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put('/einstellungen/passwort', [
            'current_password' => 'falsch',
            'password' => 'neuesPasswort1',
            'password_confirmation' => 'neuesPasswort1',
        ])->assertSessionHasErrors('current_password');

        $this->actingAs($user)->put('/einstellungen/passwort', [
            'current_password' => 'password',
            'password' => 'neuesPasswort1',
            'password_confirmation' => 'neuesPasswort1',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('neuesPasswort1', $user->fresh()->password));
    }
}
