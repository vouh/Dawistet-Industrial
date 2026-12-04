<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/** A product category, managed in Settings. Products store its slug in their `category` column. */
class Category extends Model
{
    use HasImage;

    protected $fillable = ['name', 'image', 'tagline', 'sort_order'];

    /** @var Collection<string, Category>|null all categories by slug, loaded once per request */
    private static ?Collection $bySlug = null;

    protected static function booted(): void
    {
        // The slug is used in links (/products#thermal) and stored on products, so it is set once and never changes.
        static::creating(function (Category $category) {
            $base = Str::limit(Str::slug($category->name), 28, '') ?: 'category';
            $slug = $base;
            for ($i = 2; static::where('slug', $slug)->exists(); $i++) {
                $slug = "{$base}-{$i}";
            }
            $category->slug = $slug;
        });

        static::saved(fn () => static::flushLookup());
        static::deleted(fn () => static::flushLookup());
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'category', 'slug');
    }

    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('name');
    }

    /** Every category keyed by slug. Cached for the request, as each product looks up its category. */
    public static function lookup(): Collection
    {
        return static::$bySlug ??= static::ordered()->get()->keyBy('slug');
    }

    /** The category with this slug; an unsaved stand-in if it no longer exists, so pages never break. */
    public static function forSlug(?string $slug): ?self
    {
        if ($slug === null || $slug === '') {
            return null;
        }

        return static::lookup()->get($slug) ?? (new static)->forceFill(['slug' => $slug, 'name' => Str::headline($slug)]);
    }

    public static function flushLookup(): void
    {
        static::$bySlug = null;
    }
}
