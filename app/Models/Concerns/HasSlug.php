<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/** A `slug` made from the title, used in detail-page URLs such as /services/{slug}. */
trait HasSlug
{
    protected static function bootHasSlug(): void
    {
        // Slug is set once on create so URLs stay stable after a rename.
        static::creating(function (Model $model) {
            $model->slug = static::uniqueSlug($model->title);
        });
    }

    private static function uniqueSlug(?string $title): string
    {
        $base = Str::limit(Str::slug((string) $title), 70, '') ?: Str::kebab(class_basename(static::class));
        $slug = $base;
        for ($i = 2; static::where('slug', $slug)->exists(); $i++) {
            $slug = "{$base}-{$i}";
        }

        return $slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
