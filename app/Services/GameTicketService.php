<?php

namespace App\Services;

use App\Models\GameTicket;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Einmalige Login-Tickets, mit denen sich der Spiel-Client am Spielserver
 * anmeldet. Gespeichert wird nur der SHA-256-Hash.
 */
class GameTicketService
{
    public const LENGTH = 40;

    public const TTL_SECONDS = 60;

    public function issue(User $user): string
    {
        $ticket = Str::random(self::LENGTH);

        // Bewusst ohne Transaktion: zwei gleichzeitige Aufrufe können sich so
        // nicht gegenseitig blockieren. Schlimmstenfalls bleibt kurz ein
        // zweites Ticket bestehen, das nach 60 Sekunden ohnehin verfällt.
        GameTicket::where('expires_at', '<', now())->delete();
        GameTicket::where('user_id', $user->id)->delete();

        GameTicket::create([
            'user_id' => $user->id,
            'token_hash' => hash('sha256', $ticket),
            'expires_at' => now()->addSeconds(self::TTL_SECONDS),
        ]);

        return $ticket;
    }

    public function redeem(string $ticket): ?User
    {
        if (strlen($ticket) !== self::LENGTH) {
            return null;
        }

        $hash = hash('sha256', $ticket);

        return DB::transaction(function () use ($hash): ?User {
            $record = GameTicket::where('token_hash', $hash)->lockForUpdate()->first();

            // Das Löschen entscheidet: von zwei gleichzeitigen Einlösungen
            // gewinnt nur diejenige, die die Zeile tatsächlich entfernt.
            if ($record === null || GameTicket::whereKey($record->id)->delete() !== 1) {
                return null;
            }

            if ($record->expires_at->lt(now())) {
                return null;
            }

            $user = $record->user;

            return $user === null || $user->isBanned() ? null : $user;
        });
    }
}
