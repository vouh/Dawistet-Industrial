<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/** An installation service shown on the Services page (and, with a summary, on the home page). */
class Service extends Model
{
    use HasImage, Publishable;

    protected $fillable = ['slug', 'title', 'summary', 'text', 'points', 'image', 'alt', 'status', 'sort_order'];

    protected function casts(): array
    {
        return ['points' => 'array'];
    }

    protected static function booted(): void
    {
        // Slug is set once on create so /services/{slug} URLs stay stable after a rename.
        static::creating(function (Service $service) {
            $base = Str::limit(Str::slug($service->title), 70, '') ?: 'service';
            $slug = $base;
            for ($i = 2; static::where('slug', $slug)->exists(); $i++) {
                $slug = "{$base}-{$i}";
            }
            $service->slug = $slug;
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** Public detail page for this service. */
    public function url(): string
    {
        return route('services.show', $this);
    }
}

