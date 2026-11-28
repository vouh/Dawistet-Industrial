<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('admin:password {email?}', function (?string $email = null) {
    $email ??= text('Admin email', default: config('site.admin.email'), required: true);
    $password = password('New password (min 8 characters)', required: true, validate: fn ($v) => strlen($v) < 8 ? 'Use at least 8 characters.' : null);

    $user = User::firstOrNew(['email' => $email]);
    $user->name ??= config('site.admin.name');
    $user->password = $password;
    $user->save();

    $this->info(($user->wasRecentlyCreated ? 'Created' : 'Updated')." admin account {$email}. Sign in at /admin.");
})->purpose('Create an admin account or set its password');
