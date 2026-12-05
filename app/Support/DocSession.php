<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * One-time-style docs access tickets bound to the browser session.
 * Guessing /documentation URLs without a valid session ticket fails.
 */
class DocSession
{
    public const SESSION_KEY = 'doc_admin_tickets';

    public const TTL_HOURS = 12;

    /** Mint a fresh random ticket for this admin session and return it. */
    public static function mint(Request $request): string
    {
        $ticket = Str::lower(Str::random(40));
        $tickets = $request->session()->get(self::SESSION_KEY, []);

        // Drop stale tickets so the session bag stays small.
        $tickets = array_filter($tickets, fn ($meta) => is_array($meta)
            && isset($meta['expires'])
            && $meta['expires'] > time());

        $tickets[$ticket] = [
            'user_id' => $request->user()?->id,
            'expires' => now()->addHours(self::TTL_HOURS)->getTimestamp(),
            'session' => $request->session()->getId(),
        ];

        $request->session()->put(self::SESSION_KEY, $tickets);

        return $ticket;
    }

    public static function valid(Request $request, string $ticket): bool
    {
        if (! $request->user()) {
            return false;
        }

        $tickets = $request->session()->get(self::SESSION_KEY, []);
        $meta = $tickets[$ticket] ?? null;

        if (! is_array($meta)) {
            return false;
        }

        if (($meta['expires'] ?? 0) < time()) {
            unset($tickets[$ticket]);
            $request->session()->put(self::SESSION_KEY, $tickets);

            return false;
        }

        if (($meta['user_id'] ?? null) !== $request->user()->id) {
            return false;
        }

        if (($meta['session'] ?? null) !== $request->session()->getId()) {
            return false;
        }

        return true;
    }
}
