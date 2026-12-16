<?php

namespace App\Http\Controllers;

use App\Services\GameTicketService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PlayController extends Controller
{
    public function __invoke(Request $request, GameTicketService $tickets): Response
    {
        return response()
            ->view('play', ['ticket' => $tickets->issue($request->user())])
            ->header('Cache-Control', 'no-store');
    }
}
