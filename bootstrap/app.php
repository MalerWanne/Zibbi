<?php

use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\LogoutBanned;
use App\Http\Middleware\VerifyGameServerSecret;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            LogoutBanned::class,
        ]);
        $middleware->alias([
            'admin' => EnsureAdmin::class,
            'game.secret' => VerifyGameServerSecret::class,
        ]);
        // Meldet alle anderen Sitzungen ab, sobald sich das Passwort ändert.
        $middleware->authenticateSessions();
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('home'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
