<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\DocShareLink;
use App\Models\Setting;
use App\Models\User;
use App\Models\WhyChooseCard;
use App\Support\InputRules;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.settings', [
            'emails' => Setting::notifyEmails(),
            'categories' => Category::ordered()->withCount('products')->get(),
            'whyCards' => WhyChooseCard::ordered()->get(),
            'admins' => $request->user()->isSuperAdmin() ? User::orderByRaw('role = ? desc', [User::SUPER_ADMIN])->orderBy('name')->get() : null,
            'suggestedPassword' => AdminUserController::generatePassword(),
            'docShareLinks' => DocShareLink::query()->latest()->get(),
            'openModal' => session('settings_modal'),
        ]);
    }

    public function addEmail(Request $request): RedirectResponse
    {
        $emails = Setting::notifyEmails();
        $request->merge(['email' => mb_strtolower(trim((string) $request->input('email')))]);

        $email = $request->validateWithBag('notify', [
            'email' => [...InputRules::email(required: true), Rule::notIn($emails)],
        ], ['email.not_in' => 'That email is already on the list.', ...InputRules::messages()])['email'];

        Setting::put('notify_emails', [...$emails, $email]);

        return back()->with('status', "{$email} added")->with('settings_modal', 'emails');
    }

    public function removeEmail(Request $request): RedirectResponse
    {
        $email = (string) $request->input('email');
        Setting::put('notify_emails', array_values(array_diff(Setting::notifyEmails(), [$email])));

        return back()->with('status', "{$email} removed")->with('settings_modal', 'emails');
    }

}
