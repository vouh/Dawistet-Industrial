<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/** Site content with a published/draft `status` and an admin-controlled `sort_order`. */
trait Publishable
{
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
}
