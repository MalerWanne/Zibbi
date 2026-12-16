<?php

namespace App\Rules;

use App\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * 3–20 Zeichen aus Buchstaben, Ziffern, - und _; eindeutig ohne Beachtung
 * der Groß-/Kleinschreibung.
 */
class Username implements ValidationRule
{
    public const PATTERN = '/\A[A-Za-z0-9_-]{3,20}\z/';

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! preg_match(self::PATTERN, $value)) {
            $fail('Der Nutzername braucht 3 bis 20 Zeichen und darf nur Buchstaben, Ziffern, - und _ enthalten.');

            return;
        }

        if (User::where('username_lower', mb_strtolower($value))->exists()) {
            $fail('Dieser Nutzername ist bereits vergeben.');
        }
    }
}
