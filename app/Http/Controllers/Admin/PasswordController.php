<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ThrottlesAdminAccess;
use App\Http\Controllers\Controller;
use App\Mail\AdminPasswordResetLink;
use App\Models\User;
use App\Support\InputRules;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/** Forgot password (emailed reset link) and the forced change after signing in with a temporary password. */
class PasswordController extends Controller
{
    use ThrottlesAdminAccess;

    public function forgotForm(): View
    {
        return view('admin.password-forgot');
    }

    /** Email a one-time reset link (valid 24 hours) to an existing admin. */
    public function sendResetLink(Request $request): RedirectResponse
    {
        $this->ensureNotLocked($request, 'admin.password.forgot');
        $email = $request->validate(['email' => InputRules::email(required: true)])['email'];
        $user = User::where('email', $email)->first();

        if (! $user) {
            $this->recordFailure($request, 'admin.password.forgot');

            throw ValidationException::withMessages(['email' => 'This account does not exist.']);
        }

        if ($user->isSuspended()) {
            throw ValidationException::withMessages(['email' => User::SUSPENDED_MESSAGE]);
        }

        $broker = Password::broker();
        if ($broker->getRepository()->recentlyCreatedToken($user)) {
            throw ValidationException::withMessages(['email' => 'A reset link was just sent. Check your email, or wait a minute and try again.']);
        }

        // The link uses this site's own address: localhost when running locally, the live domain in production.
        $url = route('admin.password.reset', ['token' => $broker->createToken($user), 'email' => $user->email]);
        $hours = intdiv((int) config('auth.passwords.users.expire'), 60);

        try {
            Mail::to($user->email)->send(new AdminPasswordResetLink($user->name, $url, $hours));
        } catch (\Throwable $e) {
            report($e);
            $broker->deleteToken($user);

            throw ValidationException::withMessages(['email' => 'We couldn’t send the email. Try again in a minute.']);
        }

        return back()->with('status', "Reset link sent to {$user->email}. It expires in {$hours} hours.");
    }

    public function resetForm(Request $request, string $token): View
    {
        $user = User::where('email', (string) $request->query('email'))->first();

        return view('admin.password-reset', [
            'token' => $token,
            'email' => $user?->email,
            'valid' => $user && Password::broker()->tokenExists($user, $token),
        ]);
    }

    public function reset(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string', 'max:200'],
            'email' => InputRules::email(required: true),
            'password' => InputRules::newPassword(),
        ]);

        $status = Password::broker()->reset($data, function (User $user, string $password) {
            $user->forceFill([
                'password' => $password,
                'must_change_password' => false,
                'temp_password' => null,
                'remember_token' => Str::random(60),
            ])->save();
        });

        if ($status !== Password::PASSWORD_RESET) {
            return redirect()->route('admin.password.forgot')->withErrors([
                'email' => 'That reset link has expired or was already used. Ask for a new one.',
            ]);
        }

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
