<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Signs an admin out after 30 minutes without activity, or once no admin tab has been open
 * for a few minutes. Open admin pages ping every minute (admin.ping), so closing the browser
 * stops the pings, and a tab Chrome restores later (Ctrl+Shift+T, "continue where you left
 * off") finds the session expired. Pings show the tab is open but don't count as activity.
 */
class EnsureAdminSessionFresh
{
    public const IDLE_SECONDS = 30 * 60;

    public const CLOSED_SECONDS = 5 * 60;

    public const EXPIRED_MESSAGE = 'You were signed out. Sign in again to continue.';

    public function handle(Request $request, Closure $next): Response
    {
        $session = $request->session();
        $now = now()->timestamp;
        $activeAt = $session->get('admin_active_at', $now);
        $seenAt = $session->get('admin_seen_at', $now);

        if ($now - $activeAt > self::IDLE_SECONDS || $now - $seenAt > self::CLOSED_SECONDS) {
            Auth::logout();
            $session->invalidate();
            $session->regenerateToken();

            return $request->expectsJson()
                ? response()->json(['message' => self::EXPIRED_MESSAGE], 401)
                : redirect()->route('admin.login')->withErrors(['email' => self::EXPIRED_MESSAGE]);
        }

        $session->put('admin_seen_at', $now);
        if (! $request->routeIs('admin.ping')) {
            $session->put('admin_active_at', $now);
        }

        return $next($request);
    }
}
