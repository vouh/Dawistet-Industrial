<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** Rejects HTML tags, script URLs and control characters, so a field only ever holds ordinary text. */
class PlainText implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            return;
        }

        // A "<" followed by a letter, "/", "!" or "?" opens a tag; "temperature < 900°C" is still fine.
        if (preg_match('/<\s*[a-z\/!?]/i', $value)
            || preg_match('/(javascript|vbscript|data)\s*:/i', $value)
            || preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', $value)) {
            $fail('The :attribute can only contain plain text.');
        }
    }
}
