<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** Spam guard: real enquiries rarely contain more than a couple of links. */
class MaxLinks implements ValidationRule
{
    public function __construct(private int $max = 2) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (preg_match_all('#(https?://|www\.)#i', (string) $value) > $this->max) {
            $fail("The :attribute can contain at most {$this->max} links.");
        }
    }
}
