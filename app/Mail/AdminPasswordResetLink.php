<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Email with a one-time link to choose a new admin password. */
class AdminPasswordResetLink extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public string $name, public string $url, public int $hours) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Reset your Dawistet admin password');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.admin-password-reset');
    }
}
