<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Swap stock placeholder photos for the company's own photos (public/images/N.webp).
 * Only products still on an Unsplash placeholder are touched, so admin-uploaded images are kept.
 */
return new class extends Migration
{
    private const PHOTOS = [
        'Rockwool' => 20,
        'Ceramic Fibre Blankets' => 4,
        'Ceramic Boards' => 19,
        'Fibreglass Blankets' => 21,
        'PE Foam' => 2,
        'Vermiculite' => 3,
        'Roof Ventilators' => 44,
        'Refractory Fire Bricks' => 17,
        'Maxheat K' => 8,
        'Refractory Mortar & Cement' => 14,
        'Polyethylene Foam' => 39,
        'Armaflex' => 36,
        'Ceramic Tape & Rope' => 38,
    ];

    public function up(): void
    {
        foreach (self::PHOTOS as $name => $photo) {
            DB::table('products')
                ->where('name', $name)
                ->where('image', 'like', 'https://images.unsplash.com/%')
                ->update(['image' => "images/{$photo}.webp"]);
        }
    }

    public function down(): void
    {
        // Placeholders are not restored; set images from the admin instead.
    }
};