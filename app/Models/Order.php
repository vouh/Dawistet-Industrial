<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Models\Concerns\HasLineItems;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasLineItems;

    public const REFERENCE_PREFIX = 'O';

    protected $fillable = [
        'quote_id', 'customer_name', 'company', 'phone', 'email', 'notes',
        'discount', 'vat_rate', 'status', 'amount_paid', 'due_date',
    ];

    protected $attributes = ['status' => 'pending'];

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'due_date' => 'date',
            'amount_paid' => 'integer',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class)->orderBy('position');
    }

    public function quote(): BelongsTo
    {
        return $this->belongsTo(Quote::class);
    }

    public function balance(): int
    {
        return max(0, $this->total - $this->amount_paid);
    }

    /** unpaid · partial · paid */
    public function paymentStatus(): string
    {
        return match (true) {
            $this->total > 0 && $this->amount_paid >= $this->total => 'paid',
            $this->amount_paid > 0 => 'partial',
            default => 'unpaid',
        };
    }

    /** Create an order from a quote, copying the customer, items and totals. */
    public static function fromQuote(Quote $quote): self
    {
        $order = self::create([
            'quote_id' => $quote->id,
            ...$quote->only(['customer_name', 'company', 'phone', 'email', 'notes', 'discount', 'vat_rate']),
        ]);
        $order->syncItems($quote->itemsForForm());

        return $order;
    }
}
