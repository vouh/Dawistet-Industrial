<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class DocShareLink extends Model
{
    protected $fillable = ['token', 'label', 'code', 'created_by', 'expires_at'];

    protected function casts(): array
    {
        return [
            'code' => 'encrypted',
            'expires_at' => 'datetime',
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

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    public function isActive(): bool
    {
        return ! $this->isExpired();
    }

    /** Human label for the settings list. */
    public function validityLabel(): string
    {
        if ($this->expires_at === null) {
            return 'Unlimited (until deleted)';
        }

        if ($this->isExpired()) {
            return 'Expired '.$this->expires_at->diffForHumans();
        }

        return 'Expires '.$this->expires_at->timezone(config('app.timezone'))->format('d M Y H:i');
    }

    public static function generateToken(): string
    {
        do {
            $token = Str::lower(Str::random(32));
        } while (static::where('token', $token)->exists());

        return $token;
    }

    /** Readable access code, e.g. "Docs-4827". */
    public static function generateCode(): string
    {
        $words = ['Docs', 'Guide', 'Manual', 'Brief', 'Atlas', 'Ledger', 'Plan', 'Scope'];

        return $words[array_rand($words)].'-'.random_int(1000, 9999);
    }

    /** Build expires_at from form mode + amount. */
    public static function expiresAtFromInput(string $mode, ?int $amount): ?Carbon
    {
        return match ($mode) {
            'hours' => now()->addHours(max(1, min(8760, $amount ?? 24))),
            'days' => now()->addDays(max(1, min(365, $amount ?? 7))),
            default => null, // unlimited until deleted
        };
    }
}
