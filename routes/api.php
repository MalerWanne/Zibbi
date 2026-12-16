<?php

use App\Http\Controllers\Api\TicketController;
use Illuminate\Support\Facades\Route;

Route::post('/game/tickets/redeem', [TicketController::class, 'redeem'])
    ->middleware(['game.secret', 'throttle:120,1']);
