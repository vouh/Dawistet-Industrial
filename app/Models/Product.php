<?php

namespace App\Models;

use App\Enums\ProductCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\ViewErrorBag;

class Product extends Model
{
    protected $fillable = [
        'category', 'name', 'spec', 'description', 'uses', 'price', 'status', 'is_hot', 'image', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'category' => ProductCategory::class,
            'price' => 'integer',
            'is_hot' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('status', 'published');
    }

    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('id');
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    /** Whether the image is one we stored, rather than an external URL. */
    public function hasStoredImage(): bool
    {
        return $this->image && ! Str::startsWith($this->image, ['http://', 'https://']);
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => match (true) {
            ! $this->image => null,
            $this->hasStoredImage() => Storage::disk('public')->url($this->image),
            default => $this->image,
        });
    }

    protected function priceLabel(): Attribute
    {
        return Attribute::get(fn () => $this->price ? 'KES '.number_format($this->price) : null);
    }

    /** Public details page, e.g. /products/9/maxheat-k */
    public function url(): string
    {
        return route('products.show', ['product' => $this->id, 'slug' => Str::slug($this->name)]);
    }

    /** Typical applications as a list ("Boilers · Kilns" → ['Boilers', 'Kilns']). */
    public function usesList(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/[·,;]/u', (string) $this->uses))));
    }

    /**
     * Product to reopen the order form with after a failed website order, or null.
     *
     * @param  ViewErrorBag  $errors
     */
    public static function orderFormReopen($errors): ?array
    {
        return $errors->order->any()
            ? static::published()->find(old('product_id'))?->only(['id', 'name', 'price_label'])
            : null;
    }

    /** Highest °C rating mentioned in a spec badge, e.g. "1750°C" → 1750. */
    public function peakTemperature(): ?int
    {
        return preg_match('/(\d{3,4})\s*°C/u', (string) $this->spec, $m) ? (int) $m[1] : null;
    }
}
