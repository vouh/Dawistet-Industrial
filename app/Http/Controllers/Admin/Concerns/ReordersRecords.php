<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/** Up/down buttons for models with a `sort_order` and an ordered() scope (Publishable). */
trait ReordersRecords
{
    /** Swap the record with its neighbour. Returns false when it is already first/last. */
    protected function moveRecord(Model $record, string $direction): bool
    {
        $ids = $record->newQuery()->ordered()->pluck('id')->all();
        $from = array_search($record->getKey(), $ids, true);
        $to = $direction === 'up' ? $from - 1 : $from + 1;

        if ($from === false || ! isset($ids[$to])) {
            return false;
        }

        [$ids[$from], $ids[$to]] = [$ids[$to], $ids[$from]];

        // Renumber everything so records that shared a sort_order get a fixed place too.
        DB::transaction(function () use ($record, $ids) {
            foreach ($ids as $position => $id) {
                $record->newQuery()->whereKey($id)->update(['sort_order' => $position + 1]);
            }
        });

        return true;
    }
}
