<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\InputRules;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Super admin only: add admins with a temporary password, reset it, suspend, or remove them. */
class AdminUserController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $request->merge(['email' => mb_strtolower(trim((string) $request->input('email')))]);

        $data = $request->validateWithBag('admin', [
            'name' => InputRules::name(),
            'email' => [...InputRules::email(required: true), Rule::unique('users', 'email')],
            'temp_password' => self::tempPasswordRules(),
            'role' => ['required', Rule::in(User::ROLES)],
        ], ['email.unique' => 'There is already an admin with this email.', ...InputRules::messages()]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['temp_password'],
            'role' => $data['role'],
            'must_change_password' => true,
            'temp_password' => $data['temp_password'],
        ]);

        return back()->with('status', ($user->isSuperAdmin() ? 'Super admin' : 'Admin')." account created for {$user->email}")
            ->with('admin_opened', $user->id)
            ->with('settings_modal', 'admins');
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is($request->user()), 403, 'Change your own password with “Forgot password?” on the sign-in page.');

        $password = $request->validateWithBag('admin', ['temp_password' => self::tempPasswordRules()])['temp_password'];
        $user->update(['password' => $password, 'must_change_password' => true, 'temp_password' => $password]);

        return back()->with('status', "New temporary password set for {$user->email}")
            ->with('admin_opened', $user->id)
            ->with('settings_modal', 'admins');
    }

    /** Promote an admin to super admin, or demote a super admin back to admin. */
    public function updateRole(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is($request->user()), 403, 'You cannot change your own role.');

        $role = $request->validateWithBag('admin', ['role' => ['required', Rule::in(User::ROLES)]])['role'];

        if ($role !== User::SUPER_ADMIN && $user->isLastActiveSuperAdmin()) {
            return back()->withErrors(['role' => 'There must always be at least one super admin.'], 'admin');
        }

        $user->update(['role' => $role]);

        return back()->with('status', "{$user->name} is now ".User::roleLabel($role))->with('admin_opened', $user->id)->with('settings_modal', 'admins');
    }

    /** Block sign-in without deleting the account. Takes effect on their next request. */
    public function suspend(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is($request->user()), 403, 'You cannot suspend your own account.');

        if ($user->isLastActiveSuperAdmin()) {
            return back()->withErrors(['role' => 'There must always be at least one active super admin.'], 'admin')->with('admin_opened', $user->id);
        }

        $user->update(['suspended_at' => now()]);

        return back()->with('status', "{$user->name} is suspended and can no longer sign in")->with('admin_opened', $user->id)->with('settings_modal', 'admins');
    }

    public function unsuspend(User $user): RedirectResponse
    {
        $user->update(['suspended_at' => null]);

        return back()->with('status', "{$user->name} can sign in again")->with('admin_opened', $user->id)->with('settings_modal', 'admins');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is($request->user()), 403, 'You cannot delete your own account.');

        if ($user->isLastActiveSuperAdmin()) {
            return redirect()->route('admin.settings')->withErrors(['role' => 'There must always be at least one active super admin.'], 'admin');
        }

        $user->delete();

        return redirect()->route('admin.settings')
            ->with('status', ($user->isSuperAdmin() ? 'Super admin' : 'Admin')." account {$user->email} deleted")
            ->with('settings_modal', 'admins');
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
