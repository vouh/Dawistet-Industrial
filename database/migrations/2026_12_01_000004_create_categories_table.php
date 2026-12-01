<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Product categories move from code into the database so they can be managed in Settings.
 * products.category keeps holding the category's slug ("thermal"); the foreign key stops
 * a category from being deleted while products still use it.
 */
return new class extends Migration
{
    private const DEFAULTS = [
        'thermal' => 'Thermal Insulation',
        'refractory' => 'Refractory Materials',
        'acoustic' => 'Acoustic Insulation',
        'accessories' => 'Accessories',
    ];

    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 32)->unique(); // used in links (/products#thermal); never changes
            $table->string('name', 80);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // The four original categories, plus any other value already on a product, so the foreign key can be added.
        $categories = self::DEFAULTS;
        foreach (DB::table('products')->distinct()->pluck('category') as $slug) {
            $categories[$slug] ??= Str::headline($slug);
        }

        $now = now();
        $position = 0;
        foreach ($categories as $slug => $name) {
            DB::table('categories')->insert([
                'slug' => $slug, 'name' => $name, 'sort_order' => ++$position, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        Schema::table('products', function (Blueprint $table) {
            $table->foreign('category')->references('slug')->on('categories')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['category']);
        });
        Schema::dropIfExists('categories');
    }
};
