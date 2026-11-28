<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Models\Concerns\HasLineItems;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasLineItems;

    public const REFERENCE_PREFIX = 'O';

    protected $fillable = [
        'customer_name', 'company', 'phone', 'email', 'notes',
        'discount', 'vat_rate', 'status', 'amount_paid', 'due_date', 'source',
    ];

    protected $attributes = ['status' => 'pending', 'source' => 'admin'];

    public function isFromWebsite(): bool
    {
        return $this->source === 'website';
    }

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
}
