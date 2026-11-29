<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Mail;

/** Emails a copy of new website orders and enquiries to the addresses set on the admin Settings page. */
class ForwardToTeam
{
    public static function send(Mailable $mail): void
    {
        $emails = Setting::notifyEmails();

        if (! $emails) {
            return;
        }

        // Sent after the visitor's page has loaded, so a slow or failed send never affects them.
        defer(function () use ($mail, $emails) {
            foreach ($emails as $email) {
                try {
                    Mail::to($email)->send(clone $mail);
                } catch (\Throwable $e) {
                    report($e);
                }
            }
        });
    }
}
