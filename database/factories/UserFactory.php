<?php

namespace Database\Factories;

use App\Enums\Rank;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'username' => fake()->unique()->regexify('[A-Za-z][A-Za-z0-9]{5,11}'),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn (): array => ['rank' => Rank::Admin]);
    }

    public function moderator(): static
    {
        return $this->state(fn (): array => ['rank' => Rank::Moderator]);
    }

    public function banned(): static
    {
        return $this->state(fn (): array => ['banned_at' => now()]);
    }
}
