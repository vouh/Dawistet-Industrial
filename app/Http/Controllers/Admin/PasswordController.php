<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ThrottlesAdminAccess;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\InputRules;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/** Forgot password (emailed code) and the forced change after signing in with a temporary password. */
class PasswordController extends Controller
{
    use ThrottlesAdminAccess;

    public function forgotForm(): View
    {
        return view('admin.password-forgot');
    }

    public function sendResetCode(Request $request): RedirectResponse
    {
        $this->ensureNotLocked($request, 'admin.password.forgot');
        $email = $request->validate(['email' => InputRules::email(required: true)])['email'];
        $user = User::where('email', $email)->first();

        if (! $user) {
            $this->recordFailure($request, 'admin.password.forgot');

            throw ValidationException::withMessages(['email' => 'This account does not exist.']);
        }

        $this->sendCode($request, $user, 'admin_reset', 'reset', 'admin.password.forgot');

        return redirect()->route('admin.password.reset');
    }

    public function resetForm(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has('admin_reset.user_id')) {
            return redirect()->route('admin.password.forgot');
        }

        return view('admin.password-reset', ['expiresAt' => $request->session()->get('admin_reset.expires_at')]);
    }

    public function reset(Request $request): RedirectResponse
    {
        $this->ensureNotLocked($request, 'admin.password.forgot');
        $data = $request->validate([
            'code' => ['required', 'string', 'max:12'],
            'password' => InputRules::newPassword(),
        ]);
        $pending = $request->session()->get('admin_reset');

        if (! $pending || now()->timestamp > $pending['expires_at']) {
            $request->session()->forget('admin_reset');

            return redirect()->route('admin.password.forgot')->withErrors([
                'email' => 'That code has expired. Ask for a new one.',
            ]);
        }

        if (! $this->codeMatches($request, $pending)) {
            $this->recordFailure($request, 'admin.password.forgot');

            throw ValidationException::withMessages(['code' => 'That code isn’t right. Try again.']);
        }

        User::findOrFail($pending['user_id'])->update(['password' => $data['password'], 'must_change_password' => false, 'temp_password' => null]);
        $this->clearFailures($request);
        $request->session()->forget('admin_reset');

        return redirect()->route('admin.login')->with('status', 'Password changed. Sign in with your new password.');
    }

    public function changeForm(Request $request): View|RedirectResponse
    {
        return $request->user()->must_change_password
            ? view('admin.password-change')
            : redirect()->route('admin.dashboard');
    }

    public function change(Request $request): RedirectResponse
    {
        $data = $request->validate(['password' => InputRules::newPassword()]);
        $user = $request->user();

        if (password_verify($data['password'], $user->password)) {
            throw ValidationException::withMessages(['password' => 'Choose a new password, not the temporary one.']);
        }

        $user->update(['password' => $data['password'], 'must_change_password' => false, 'temp_password' => null]);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')->with('status', 'Password set. Next time you sign in we’ll email you a code.');
    }
}
