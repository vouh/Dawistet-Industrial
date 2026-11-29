<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminLoginCode extends Mailable
{
    use Queueable, SerializesModels;

    /** @param string $purpose "sign-in" or "reset" */
    public function __construct(public string $code, public int $minutes, public string $purpose = 'sign-in') {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->purpose === 'reset'
            ? "Your password reset code: {$this->code}"
            : "Your admin sign-in code: {$this->code}");
    }

    public function content(): Content
    {
        return new Content(view: 'emails.admin-login-code');
    }
}
