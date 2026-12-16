<?php

namespace App\Models;

use App\Enums\Rank;
use App\Notifications\ResetPasswordNotification;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['username', 'email', 'password', 'motto', 'avatar_color'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const DEFAULT_AVATAR_COLOR = '#4fc3f7';

    protected $attributes = [
        'motto' => '',
        'avatar_color' => self::DEFAULT_AVATAR_COLOR,
        'rank' => 'member',
        'points' => 0,
        'online' => false,
    ];

    protected static function booted(): void
    {
        static::saving(function (User $user): void {
            $user->username_lower = mb_strtolower($user->username);
            $user->email = mb_strtolower($user->email);
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'rank' => Rank::class,
            'points' => 'integer',
            'online' => 'boolean',
            'banned_at' => 'datetime',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->rank === Rank::Admin;
    }

    public function isBanned(): bool
    {
        return $this->banned_at !== null;
    }

    public function getRouteKeyName(): string
    {
        return 'username_lower';
    }

    public function resolveRouteBinding($value, $field = null)
    {
        return parent::resolveRouteBinding(
            $field === null ? mb_strtolower((string) $value) : $value,
            $field,
        );
    }

    public function getRouteKey(): string
    {
        return $this->username;
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }
}
