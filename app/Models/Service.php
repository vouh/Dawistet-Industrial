<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use App\Models\Concerns\HasSlug;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;

/** An installation service shown on the Services page (and, with a summary, on the home page). */
class Service extends Model
{
    use HasImage, HasSlug, Publishable;

    protected $fillable = ['slug', 'title', 'summary', 'text', 'points', 'image', 'alt', 'status', 'sort_order'];

    protected function casts(): array
    {
        return ['points' => 'array'];
    }

    /** Public detail page for this service. */
    public function url(): string
    {
        return route('services.show', $this);
    }
}
