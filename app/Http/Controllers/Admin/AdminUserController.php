<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\InputRules;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Super admin only: add admins with a temporary password, reset it, or remove them. */
class AdminUserController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $request->merge(['email' => mb_strtolower(trim((string) $request->input('email')))]);

        $data = $request->validateWithBag('admin', [
            'name' => InputRules::name(),
            'email' => [...InputRules::email(required: true), Rule::unique('users', 'email')],
            'temp_password' => self::tempPasswordRules(),
        ], ['email.unique' => 'There is already an admin with this email.', ...InputRules::messages()]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['temp_password'],
            'role' => User::ADMIN,
            'must_change_password' => true,
            'temp_password' => $data['temp_password'],
        ]);

        return back()->with('status', "Admin account created for {$user->email}")->with('admin_opened', $user->id);
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        abort_if($user->isSuperAdmin(), 403, 'The super admin resets their password with “Forgot password?”.');

        $password = $request->validateWithBag('admin', ['temp_password' => self::tempPasswordRules()])['temp_password'];
        $user->update(['password' => $password, 'must_change_password' => true, 'temp_password' => $password]);

        return back()->with('status', "New temporary password set for {$user->email}")->with('admin_opened', $user->id);
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_if($user->isSuperAdmin(), 403, 'The super admin account cannot be deleted.');
        abort_if($user->is($request->user()), 403, 'You cannot delete your own account.');

        $user->delete();

        return back()->with('status', "Admin account {$user->email} deleted");
    }

    /** A readable temporary password, e.g. "Kiln-4827". The super admin can also type their own. */
    public static function generatePassword(): string
    {
        $words = ['Kiln', 'Brick', 'Steam', 'Flame', 'Boiler', 'Oven', 'Torch', 'Forge', 'Ember', 'Cinder'];

        return $words[array_rand($words)].'-'.random_int(1000, 9999);
    }

    /** Where the new admin signs in: the live site always, plus this machine when running locally. */
    public static function loginLinks(): array
    {
        $links = ['Live website' => rtrim(config('site.live_url'), '/').'/admin/login'];

        if (app()->isLocal() || str_contains((string) config('app.url'), 'localhost')) {
            $links['This computer (local)'] = route('admin.login');
        }

        return $links;
    }

    private static function tempPasswordRules(): array
    {
        return ['required', 'string', 'min:6', 'max:100', 'regex:/^\S+$/'];
    }

}
