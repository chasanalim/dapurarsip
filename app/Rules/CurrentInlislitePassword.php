<?php

namespace App\Rules;

use App\Support\InlislitePassword;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Validasi "password saat ini" dengan format hash INLISLite.
 */
class CurrentInlislitePassword implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $user = auth()->user();

        if (! $user || ! InlislitePassword::check((string) $value, $user->password_hash)) {
            $fail('Password saat ini tidak sesuai.');
        }
    }
}
