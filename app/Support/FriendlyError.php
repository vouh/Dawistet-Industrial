<?php

namespace App\Support;

use Illuminate\Database\QueryException;
use PDOException;
use Throwable;

/**
 * Plain-language wording for errors that stop a whole page or request (not form validation,
 * which is shown next to the fields). Used by the error pages and by JSON error responses.
 */
final class FriendlyError
{
    /** @return array{title: string, message: string, tips: list<string>, retry: bool} */
    public static function for(int $status, ?string $reason = null): array
    {
        if ($reason === 'database') {
            return self::make(
                "We can't load this right now",
                'Our system couldn’t reach its database, so this page can’t show its information. This is usually brief.',
                ['Wait a minute, then press Try again.', 'If it keeps happening, call or WhatsApp us and we’ll help directly.'],
            );
        }

        return match (true) {
            $status === 401 => self::make(
                'Please sign in',
                'You need to be signed in to open this page.',
                ['Sign in, then open the page again.'],
                retry: false,
            ),
            $status === 403 => self::make(
                "You don't have access to this",
                'Your account isn’t allowed to open this page or do this action.',
                ['If you need access, ask a super admin.'],
                retry: false,
            ),
            $status === 404 => self::make(
                "We couldn't find that page",
                'The link may be old, mistyped, or the item may have been removed.',
                ['Check the address, or go back and try another link.'],
                retry: false,
            ),
            $status === 405 => self::make(
                "That link can't be opened directly",
                'This address only works from a button or form on the site.',
                ['Go back and use the button on the page.'],
                retry: false,
            ),
            $status === 419 => self::make(
                'This page has expired',
                'For your security, forms stop working if the page stays open too long.',
                ['Reload the page, then fill in and send the form again.'],
            ),
            $status === 429 => self::make(
                'Too many attempts',
                'You’ve tried this several times in a short time, so we’ve paused it to keep your account safe.',
                ['Wait a minute, then try again.'],
            ),
            $status === 503 => self::make(
                "We're updating the site",
                'We’re putting a quick update live. The site will be back in a moment.',
                ['This page will retry by itself, or press Try again in a minute.'],
            ),
            $status >= 500 => self::make(
                'Something went wrong on our side',
                'It’s not you: we hit an unexpected problem while loading this.',
                ['Press Try again in a moment.', 'If it keeps happening, call or WhatsApp us.'],
            ),
            default => self::make(
                "That didn't work",
                'Something stopped this request from finishing.',
                ['Go back and try again.'],
            ),
        };
    }

    /** True when the database server can't be reached or refuses the login (not a bug in a query). */
    public static function isDatabaseDown(Throwable $e): bool
    {
        if (! $e instanceof QueryException && ! $e instanceof PDOException) {
            return false;
        }

        // Connection-level failures carry a driver code: [2002] refused, [1045] access denied,
        // [2006]/[2013] connection lost, [1049] unknown database. SQLSTATE 08xxx = connection exception.
        return (bool) preg_match('/SQLSTATE\[(HY000|08\d{3})\] \[(2002|2003|2006|2013|1044|1045|1049)\]|SQLSTATE\[08\d{3}\]/', $e->getMessage());
    }

    private static function make(string $title, string $message, array $tips, bool $retry = true): array
    {
        return compact('title', 'message', 'tips', 'retry');
    }
}
