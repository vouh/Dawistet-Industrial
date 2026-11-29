<?php

namespace App\Models;

use App\Enums\EnquiryStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enquiry extends Model
{
    protected $fillable = ['name', 'company', 'phone', 'email', 'interest', 'message', 'status'];

    protected $attributes = ['status' => 'new'];

    protected function casts(): array
    {
        return ['status' => EnquiryStatus::class];
    }

    public function replies(): HasMany
    {
        return $this->hasMany(EnquiryReply::class)->latest();
    }

    /** wa.me link that sends this request to the Dawistet team. */
    public function whatsappUrl(): string
    {
        $text = collect([
            'NEW QUOTE REQUEST — dawistetindustrial.com',
            "Name: {$this->name}",
            $this->company ? "Company: {$this->company}" : null,
            "Phone: {$this->phone}",
            $this->email ? "Email: {$this->email}" : null,
            "Interested in: {$this->interest}",
            "Details: {$this->message}",
        ])->filter()->implode("\n");

        return 'https://wa.me/'.config('site.phone_intl').'?text='.rawurlencode($text);
    }

    /** wa.me link for the team to reply to the customer (Kenyan numbers normalised to 254…). */
    public function replyUrl(): ?string
    {
        $digits = preg_replace('/\D+/', '', $this->phone);
        if (str_starts_with($digits, '0')) {
            $digits = '254'.substr($digits, 1);
        }

        return strlen($digits) >= 9 ? "https://wa.me/{$digits}" : null;
    }
}
