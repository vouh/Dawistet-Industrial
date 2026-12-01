<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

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

    /**
     * Create records at the top of the list (newest first), keeping the order of the given rows.
     *
     * @return list<static>
     */
    public static function createAtTop(array ...$rows): array
    {
        return DB::transaction(function () use ($rows) {
            static::query()->increment('sort_order', count($rows));

            return array_map(fn ($row, $i) => static::create([...$row, 'sort_order' => $i + 1]), $rows, array_keys($rows));
        });
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }
}
