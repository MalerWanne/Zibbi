<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyGameServerSecret
{
    public function handle(Request $request, Closure $next): Response
    {
        $expected = config('zibbi.game_server_secret');
        $given = $request->header('X-Game-Secret');

        if (! is_string($expected) || $expected === '' || ! is_string($given) || ! hash_equals($expected, $given)) {
            abort(403);
        }

        return $next($request);
    }
}
