<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Products, services and projects are now listed newest first (new ones are added at the top).
 * Re-sort what is already there the same way, so items added before this change move up too.
 * Items created at the same moment (the starter catalogue) keep their order among themselves.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['products', 'services', 'projects'] as $table) {
            $ids = DB::table($table)->orderByDesc('created_at')->orderBy('sort_order')->orderBy('id')->pluck('id');

            DB::transaction(function () use ($table, $ids) {
                foreach ($ids as $position => $id) {
                    DB::table($table)->where('id', $id)->update(['sort_order' => $position + 1]);
                }
            });
        }
    }

    public function down(): void
    {
        // The previous order is not restored.
    }
};
