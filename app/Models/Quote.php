<?php

namespace App\Models;

use App\Enums\QuoteStatus;
use App\Models\Concerns\HasLineItems;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Quote extends Model
{
    use HasLineItems;

    public const REFERENCE_PREFIX = 'Q';

    protected $fillable = [
        'enquiry_id', 'customer_name', 'company', 'phone', 'email', 'notes',
        'discount', 'vat_rate', 'status', 'valid_until',
    ];

    protected $attributes = ['status' => 'draft'];

    protected function casts(): array
    {
        return [
            'status' => QuoteStatus::class,
            'valid_until' => 'date',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(QuoteItem::class)->orderBy('position');
    }

    public function enquiry(): BelongsTo
    {
        return $this->belongsTo(Enquiry::class);
    }

    public function order(): HasOne
    {
        return $this->hasOne(Order::class);
    }

    public function isExpired(): bool
    {
        return $this->valid_until?->isPast() && in_array($this->status, [QuoteStatus::Draft, QuoteStatus::Sent], true);
    }

    /** Short WhatsApp message summarising the quote for the customer. */
    public function whatsappSummary(): string
    {
        $lines = $this->items->map(fn ($i) => "• {$i->description} — ".rtrim(rtrim(number_format($i->quantity, 2), '0'), '.').($i->unit ? " {$i->unit}" : '').' × KES '.number_format($i->unit_price));

        return collect([
            "Hello {$this->customer_name}, here is your quotation {$this->reference} from ".config('site.company').':',
            '',
            ...$lines,
            '',
            'Total: KES '.number_format($this->total).($this->vat_rate ? " (incl. {$this->vat_rate}% VAT)" : ''),
            $this->valid_until ? 'Valid until '.$this->valid_until->format('j M Y').'.' : null,
            'Reply to confirm or ask any questions. — '.config('site.phone'),
        ])->filter(fn ($l) => $l !== null)->implode("\n");
    }
}
