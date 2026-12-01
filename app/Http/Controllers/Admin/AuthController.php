<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ThrottlesAdminAccess;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\InputRules;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    use ThrottlesAdminAccess;

    public function create(): View
    {
        return view('admin.login');
    }

    // Step 1: check the password, then email a one-time code instead of signing in.
    public function store(Request $request): RedirectResponse
    {
        $this->ensureNotLocked($request);

        $credentials = $request->validate([
            'email' => InputRules::email(required: true),
            'password' => ['required', 'string', 'max:'.InputRules::MAX['password']],
        ]);

        if (! Auth::validate($credentials)) {
            $this->recordFailure($request);

            throw ValidationException::withMessages([
                'email' => 'Those details don’t match an admin account.',
            ]);
        }

        $user = User::where('email', $credentials['email'])->firstOrFail();

        if ($user->isSuspended()) {
            throw ValidationException::withMessages(['email' => User::SUSPENDED_MESSAGE]);
        }

        // First sign-in with the temporary password from the super admin: no code, straight to
        // choosing a new password. Every sign-in after that uses the emailed code.
        if ($user->must_change_password) {
            $this->clearFailures($request);
            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->route('admin.password.change');
        }

        $this->sendCode($request, $user, 'admin_login', 'admin.login');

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
        $request->validate(['code' => ['required', 'string', 'max:12']]);
        $pending = $request->session()->get('admin_login');

        if (! $pending || now()->timestamp > $pending['expires_at']) {
            $request->session()->forget('admin_login');

            return redirect()->route('admin.login')->withErrors([
                'email' => 'That code has expired. Sign in again to get a new one.',
            ]);
        }

        if (! $this->codeMatches($request, $pending)) {
            $this->recordFailure($request);

            throw ValidationException::withMessages(['code' => 'That code isn’t right. Try again.']);
        }

        $this->clearFailures($request);
        $request->session()->forget('admin_login');

        // Suspended while the code was on its way.
        $user = User::find($pending['user_id']);
        if (! $user || $user->isSuspended()) {
            return redirect()->route('admin.login')->withErrors(['email' => $user ? User::SUSPENDED_MESSAGE : 'Those details don’t match an admin account.']);
        }

        Auth::login($user);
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

        $this->sendCode($request, $user, 'admin_login', 'admin.login');

        return back()->with('status', 'New code sent.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
