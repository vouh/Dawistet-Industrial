<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Shared behaviour for quotes and orders: customer snapshot, line items,
 * money totals and a short reference number (Q-0001 / O-0001).
 *
 * Using models define items(): HasMany and REFERENCE_PREFIX.
 */
trait HasLineItems
{
    public static function bootHasLineItems(): void
    {
        static::created(function (self $model) {
            $model->reference = static::REFERENCE_PREFIX.'-'.str_pad((string) $model->id, 4, '0', STR_PAD_LEFT);
            $model->saveQuietly();
        });
    }

    abstract public function items(): HasMany;

    /**
     * Replace all line items and recalculate totals.
     *
     * @param  array<int, array{description: string, quantity: float|string, unit?: ?string, unit_price: int|string, product_id?: ?int}>  $items
     */
    public function syncItems(array $items): void
    {
        $this->items()->delete();

        foreach (array_values($items) as $i => $item) {
            $quantity = round((float) $item['quantity'], 2);
            $unitPrice = (int) $item['unit_price'];

            $this->items()->create([
                'product_id' => $item['product_id'] ?? null,
                'description' => $item['description'],
                'quantity' => $quantity,
                'unit' => $item['unit'] ?? null,
                'unit_price' => $unitPrice,
                'line_total' => (int) round($quantity * $unitPrice),
                'position' => $i,
            ]);
        }

        $this->recalculate();
    }

    /** Totals: subtotal − discount, then VAT on the discounted amount. */
    public function recalculate(): void
    {
        $subtotal = (int) $this->items()->sum('line_total');
        $discount = min((int) $this->discount, $subtotal);
        $vat = (int) round(($subtotal - $discount) * (int) $this->vat_rate / 100);

        $this->forceFill([
            'subtotal' => $subtotal,
            'discount' => $discount,
            'vat_amount' => $vat,
            'total' => $subtotal - $discount + $vat,
        ])->save();
    }

    /** Customer's WhatsApp link (Kenyan 07…/01… numbers normalised to 254…). */
    public function customerWhatsappUrl(?string $text = null): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->phone);
        if (str_starts_with($digits, '0')) {
            $digits = '254'.substr($digits, 1);
        }
        if (strlen($digits) < 9) {
            return null;
        }

        return "https://wa.me/{$digits}".($text ? '?text='.rawurlencode($text) : '');
    }

    /** Line items as plain arrays, for the editor form. */
    public function itemsForForm(): array
    {
        return $this->items->map(fn ($item) => [
            'product_id' => $item->product_id,
            'description' => $item->description,
            'quantity' => (float) $item->quantity,
            'unit' => $item->unit,
            'unit_price' => $item->unit_price,
        ])->all();
    }
}
