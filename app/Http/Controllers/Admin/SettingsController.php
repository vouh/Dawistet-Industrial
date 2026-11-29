<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(): View
    {
        return view('admin.settings', ['emails' => Setting::notifyEmails()]);
    }

    public function addEmail(Request $request): RedirectResponse
    {
        $emails = Setting::notifyEmails();
        $request->merge(['email' => mb_strtolower(trim((string) $request->input('email')))]);

        $email = $request->validateWithBag('notify', [
            'email' => ['required', 'email', 'max:160', Rule::notIn($emails)],
        ], ['email.not_in' => 'That email is already on the list.'])['email'];

        Setting::put('notify_emails', [...$emails, $email]);

        return back()->with('status', "{$email} added");
    }

    public function removeEmail(Request $request): RedirectResponse
    {
        $email = (string) $request->input('email');
        Setting::put('notify_emails', array_values(array_diff(Setting::notifyEmails(), [$email])));

        return back()->with('status', "{$email} removed");
    }
}
