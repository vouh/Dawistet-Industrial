<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class DocShareLink extends Model
{
    protected $fillable = ['token', 'label', 'code', 'created_by'];

    protected function casts(): array
    {
        return [
            'code' => 'encrypted',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function shareUrl(): string
    {
        return route('docs.share', $this->token);
    }

    public static function generateToken(): string
    {
        do {
            $token = Str::lower(Str::random(24));
        } while (static::where('token', $token)->exists());

        return $token;
    }

    /** Readable access code, e.g. "Docs-4827". */
    public static function generateCode(): string
    {
        $words = ['Docs', 'Guide', 'Manual', 'Brief', 'Atlas', 'Ledger', 'Plan', 'Scope'];

        return $words[array_rand($words)].'-'.random_int(1000, 9999);
    }
}
