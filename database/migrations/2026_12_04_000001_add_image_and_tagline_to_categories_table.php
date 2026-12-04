<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Home-page category cards need a photo and short line of copy managed with the category,
 * rather than hardcoded image numbers in the Blade view.
 */
return new class extends Migration
{
    private const DEFAULTS = [
        'thermal' => ['images/4.webp', 'Thermal supply ready'],
        'refractory' => ['images/17.webp', 'Rated to 1750°C'],
        'acoustic' => ['images/39.webp', 'Noise control stock'],
        'accessories' => ['images/38.webp', 'Tapes · gaskets · cladding'],
    ];

    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('image', 2048)->nullable()->after('name');
            $table->string('tagline', 120)->nullable()->after('image');
        });

        foreach (self::DEFAULTS as $slug => [$image, $tagline]) {
            DB::table('categories')->where('slug', $slug)->update([
                'image' => $image,
                'tagline' => $tagline,
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['image', 'tagline']);
        });
    }
};
