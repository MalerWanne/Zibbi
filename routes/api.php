<?php

use App\Http\Controllers\Api\TicketController;
use Illuminate\Support\Facades\Route;

Route::post('/game/tickets/redeem', [TicketController::class, 'redeem'])
    // Die Drosselung läuft vor der Prüfung des Geheimnisses, damit auch
    // Rateversuche gezählt werden.
    ->middleware(['throttle:120,1', 'game.secret']);
