<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('category', 32)->index();
            $table->string('name');
            $table->string('spec')->nullable();
            $table->text('description');
            $table->string('uses')->nullable();
            $table->unsignedInteger('price')->nullable(); // KES; null = price on request
            $table->string('status', 16)->default('published')->index();
            $table->boolean('is_hot')->default(false);
            $table->string('image')->nullable(); // external URL or path on the public disk
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
