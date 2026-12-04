<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Shareable documentation links: unique URL token + encrypted access code. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doc_share_links', function (Blueprint $table) {
            $table->id();
            $table->string('token', 64)->unique();
            $table->string('label')->nullable();
            $table->text('code'); // encrypted plaintext so admins can reveal it
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doc_share_links');
    }
};
