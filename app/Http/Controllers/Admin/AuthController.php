<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\AdminLoginCode;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    private const CODE_MINUTES = 10;

    // Wrong passwords and wrong codes both count. Hitting the limit locks the IP out.
    private const MAX_FAILURES = 3;

    private const LOCKOUT_SECONDS = 300;

    private const LOCKED_MESSAGE = 'Too many failed attempts. Try again later.';

    public function create(): View
    {
        return view('admin.login');
    }

    // Step 1: check the password, then email a one-time code instead of signing in.
    public function store(Request $request): RedirectResponse
    {
        $this->ensureNotLocked($request);

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::validate($credentials)) {
            $this->recordFailure($request);

            throw ValidationException::withMessages([
                'email' => 'Those details don’t match an admin account.',
            ]);
        }

        $user = User::where('email', $credentials['email'])->firstOrFail();
        $this->sendCode($request, $user);

        return redirect()->route('admin.login.verify');
    }

    public function verifyForm(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has('admin_login.user_id')) {
            return redirect()->route('admin.login');
        }

        return view('admin.login-verify', ['expiresAt' => $request->session()->get('admin_login.expires_at')]);
    }

    // Step 2: the emailed code completes the sign-in.
    public function verify(Request $request): RedirectResponse
    {
        $this->ensureNotLocked($request);
        $request->validate(['code' => ['required', 'string']]);
        $pending = $request->session()->get('admin_login');

        if (! $pending || now()->timestamp > $pending['expires_at']) {
            $request->session()->forget('admin_login');

            return redirect()->route('admin.login')->withErrors([
                'email' => 'That code has expired. Sign in again to get a new one.',
            ]);
        }

        if (! Hash::check(preg_replace('/\D/', '', $request->input('code')), $pending['code_hash'])) {
            $this->recordFailure($request);

            throw ValidationException::withMessages(['code' => 'That code isn’t right. Try again.']);
        }

        Cache::forget($this->failuresKey($request));
        $request->session()->forget('admin_login');
        Auth::loginUsingId($pending['user_id']);
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function resend(Request $request): RedirectResponse
    {
        $this->ensureNotLocked($request);
        $user = User::find($request->session()->get('admin_login.user_id'));

        if (! $user) {
            return redirect()->route('admin.login');
        }

        $this->sendCode($request, $user);

        return back()->with('status', 'New code sent.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    private function sendCode(Request $request, User $user): void
    {
        $code = (string) random_int(100000, 999999);

        $request->session()->put('admin_login', [
            'user_id' => $user->id,
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes(self::CODE_MINUTES)->timestamp,
        ]);

        try {
            Mail::to($user->email)->send(new AdminLoginCode($code, self::CODE_MINUTES));
        } catch (\Throwable $e) {
            report($e);
            $request->session()->forget('admin_login');

            throw ValidationException::withMessages([
                'email' => 'We couldn’t send your sign-in code. Try again in a minute.',
            ])->redirectTo(route('admin.login'));
        }
    }

    private function ensureNotLocked(Request $request): void
    {
        if (Cache::has($this->lockKey($request))) {
            $request->session()->forget('admin_login');

            throw ValidationException::withMessages(['email' => self::LOCKED_MESSAGE])
                ->redirectTo(route('admin.login'));
        }
    }

    private function recordFailure(Request $request): void
    {
        $key = $this->failuresKey($request);
        Cache::add($key, 0, now()->addMinutes(15));

        if (Cache::increment($key) < self::MAX_FAILURES) {
            return;
        }

        Cache::forget($key);
        Cache::put($this->lockKey($request), true, self::LOCKOUT_SECONDS);
        $this->ensureNotLocked($request);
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
