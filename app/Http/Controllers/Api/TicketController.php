<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\GameTicketService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function redeem(Request $request, GameTicketService $tickets): JsonResponse
    {
        $data = $request->validate(['ticket' => ['required', 'string']]);

        $user = $tickets->redeem($data['ticket']);

        abort_if($user === null, 404);

        return response()->json([
            'id' => $user->id,
            'username' => $user->username,
            'rank' => $user->rank->value,
            'motto' => $user->motto,
            'avatar_color' => $user->avatar_color,
        ]);
    }
}
