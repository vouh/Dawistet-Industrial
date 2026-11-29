<?php

namespace App\Mail;

use App\Models\Enquiry;
use App\Models\EnquiryReply;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** The team's reply to a customer's enquiry. Customer replies go to the company inbox. */
class EnquiryReplyMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Enquiry $enquiry, public EnquiryReply $reply) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->reply->subject,
            replyTo: [new Address(config('site.email'), config('site.company'))],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.enquiry-reply');
    }
}
