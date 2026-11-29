<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** 7–15 digits, optionally starting with +, with spaces, dashes, dots or brackets between them. */
class PhoneNumber implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $digits = strlen(preg_replace('/\D/', '', (string) $value));

        if (! preg_match('/^\+?[0-9\s().-]+$/', (string) $value) || $digits < 7 || $digits > 15) {
            $fail('Enter a valid phone number, e.g. 0712 345 678 or +254 712 345 678.');
        }
    }
}
