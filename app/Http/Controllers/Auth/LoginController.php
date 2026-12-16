<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    private const MAX_ATTEMPTS = 5;

    private const DECAY_SECONDS = 60;

    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        $login = mb_strtolower(trim($data['login']));
        $throttleKey = 'login:'.sha1($login).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_ATTEMPTS)) {
            throw ValidationException::withMessages([
                'login' => __('auth.throttle', ['seconds' => RateLimiter::availableIn($throttleKey)]),
            ]);
        }

        $user = User::where('username_lower', $login)->orWhere('email', $login)->first();

        // Auch ohne Treffer wird ein Hash geprüft, damit die Antwortzeit nicht
        // verrät, ob es den Namen gibt.
        $passwordMatches = Hash::check($data['password'], $user?->password ?? self::dummyHash());

        if ($user === null || ! $passwordMatches) {
            RateLimiter::hit($throttleKey, self::DECAY_SECONDS);

            throw ValidationException::withMessages(['login' => __('auth.failed')]);
        }

        // Erst nach korrektem Passwort verraten, dass das Konto gesperrt ist.
        if ($user->isBanned()) {
            throw ValidationException::withMessages(['login' => __('auth.banned')]);
        }

        RateLimiter::clear($throttleKey);
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    private static function dummyHash(): string
    {
        static $hash;

        return $hash ??= Hash::make('kein-echtes-passwort');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
