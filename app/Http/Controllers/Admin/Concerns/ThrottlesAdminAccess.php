<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Mail\AdminLoginCode;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

/**
 * Shared by sign-in and password reset: emailed one-time codes, and an IP lockout after
 * 3 failed attempts (wrong passwords and wrong codes both count) lasting 5 minutes.
 */
trait ThrottlesAdminAccess
{
    protected const CODE_MINUTES = 10;

    protected const MAX_FAILURES = 3;

    protected const LOCKOUT_SECONDS = 300;

    protected const LOCKED_MESSAGE = 'Too many failed attempts. Try again later.';

    /** Email a 6-digit code and remember it (hashed) in the session under $key. */
    protected function sendCode(Request $request, User $user, string $key, string $purpose, string $failRoute): void
    {
        $code = (string) random_int(100000, 999999);

        $request->session()->put($key, [
            'user_id' => $user->id,
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes(self::CODE_MINUTES)->timestamp,
        ]);

        try {
            Mail::to($user->email)->send(new AdminLoginCode($code, self::CODE_MINUTES, $purpose));
        } catch (\Throwable $e) {
            report($e);
            $request->session()->forget($key);

            throw ValidationException::withMessages([
                'email' => 'We couldn’t send the code. Try again in a minute.',
            ])->redirectTo(route($failRoute));
        }
    }

    protected function codeMatches(Request $request, array $pending): bool
    {
        return Hash::check(preg_replace('/\D/', '', (string) $request->input('code')), $pending['code_hash']);
    }

    protected function ensureNotLocked(Request $request, string $redirectRoute = 'admin.login'): void
    {
        if (Cache::has($this->lockKey($request))) {
            $request->session()->forget(['admin_login', 'admin_reset']);

            throw ValidationException::withMessages(['email' => self::LOCKED_MESSAGE])
                ->redirectTo(route($redirectRoute));
        }
    }

    protected function recordFailure(Request $request, string $redirectRoute = 'admin.login'): void
    {
        $key = $this->failuresKey($request);
        Cache::add($key, 0, now()->addMinutes(15));

        if (Cache::increment($key) < self::MAX_FAILURES) {
            return;
        }

        Cache::forget($key);
        Cache::put($this->lockKey($request), true, self::LOCKOUT_SECONDS);
        $this->ensureNotLocked($request, $redirectRoute);
    }

    protected function clearFailures(Request $request): void
    {
        Cache::forget($this->failuresKey($request));
    }

    private function failuresKey(Request $request): string
    {
        return 'admin-login-failures:'.$request->ip();
    }

    private function lockKey(Request $request): string
    {
        return 'admin-login-lock:'.$request->ip();
    }
}
