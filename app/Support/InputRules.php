<?php

namespace App\Support;

use App\Rules\MaxLinks;
use App\Rules\PhoneNumber;
use App\Rules\PlainText;
use Illuminate\Validation\Rules\Password;

/**
 * Shared validation for every form. Views read MAX for their maxlength attributes,
 * so the browser and the server always enforce the same limits.
 */
class InputRules
{
    public const MAX = [
        'name' => 80,
        'company' => 120,
        'phone' => 20,
        'email' => 160,
        'password' => 200,
        'message' => 2000,
        'notes' => 1000,
        'delivery' => 200,
        'subject' => 150,
        'reply' => 5000,
        'search' => 100,
        'line' => 255,
        'unit' => 20,
    ];

    /** Largest money amount accepted anywhere (KES). */
    public const MAX_AMOUNT = 1_000_000_000;

    public static function name(bool $required = true): array
    {
        return [$required ? 'required' : 'nullable', 'string', 'max:'.self::MAX['name'],
            'regex:/^[\pL\pM][\pL\pM\s.\'’-]*$/u'];
    }

    public static function company(): array
    {
        return ['nullable', 'string', 'max:'.self::MAX['company'],
            'regex:/^[\pL\pM\pN][\pL\pM\pN\s.,\'’&()\/+-]*$/u'];
    }

    public static function phone(bool $required = true): array
    {
        return [$required ? 'required' : 'nullable', 'string', 'max:'.self::MAX['phone'], new PhoneNumber];
    }

    public static function email(bool $required = false): array
    {
        return [$required ? 'required' : 'nullable', 'string', 'email:rfc,filter', 'max:'.self::MAX['email']];
    }

    /** Free text: plain text only, with a length cap and (for public forms) a link limit. */
    public static function text(string $limit, bool $required = false, bool $public = false): array
    {
        return array_values(array_filter([
            $required ? 'required' : 'nullable', 'string', 'max:'.(self::MAX[$limit] ?? $limit), new PlainText,
            $public ? new MaxLinks(2) : null,
        ]));
    }

    /** A password the person chooses: 8+ characters with a capital, a lowercase letter, a number and a symbol, typed twice. */
    public static function newPassword(): array
    {
        return ['required', 'string', 'confirmed', 'max:'.self::MAX['password'], Password::min(8)->mixedCase()->numbers()->symbols()];
    }

    public static function amount(bool $required = true): array
    {
        return [$required ? 'required' : 'nullable', 'integer', 'min:0', 'max:'.self::MAX_AMOUNT];
    }

    /** Friendly messages for the format rules above. */
    public static function messages(): array
    {
        return [
            'name.regex' => 'Names can only contain letters, spaces, hyphens and apostrophes.',
            'customer_name.regex' => 'Names can only contain letters, spaces, hyphens and apostrophes.',
            'company.regex' => 'Company names can only contain letters, numbers and simple punctuation.',
            'email.email' => 'Enter a valid email address, e.g. name@company.com.',
        ];
    }
}
