<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Share links can expire after N hours/days, or stay valid until deleted (null). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('doc_share_links', function (Blueprint $table) {
            $table->timestamp('expires_at')->nullable()->after('created_by');
        });
    }

    public function down(): void
    {
        Schema::table('doc_share_links', function (Blueprint $table) {
            $table->dropColumn('expires_at');
        });
    }
};
