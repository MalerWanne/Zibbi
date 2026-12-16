<?php

namespace App\Enums;

enum Rank: string
{
    case Member = 'member';
    case Moderator = 'moderator';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::Member => 'Mitglied',
            self::Moderator => 'Moderator',
            self::Admin => 'Admin',
        };
    }
}
