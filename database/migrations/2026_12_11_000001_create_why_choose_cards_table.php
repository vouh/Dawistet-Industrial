<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('why_choose_cards', function (Blueprint $table) {
            $table->id();
            $table->string('title', 80);
            $table->string('description', 200);
            $table->string('image')->nullable();
            $table->string('icon')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        $now = now();
        DB::table('why_choose_cards')->insert([
            [
                'title' => 'Pizza Ovens',
                'description' => 'High-heat refractory brick & castable ovens built for steady baking temperatures.',
                'image' => 'images/rokak-rotisserie.webp',
                'icon' => 'M12 2c1.5 3 4 4.5 4 8a4 4 0 11-8 0c0-1.5.5-3 1.5-4.5C9.5 7 10.5 8 12 8c0-2-1-4 0-6z',
                'sort_order' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Cyclone Installation',
                'description' => 'Precision fabrication and site installation for industrial dust & air extraction.',
                'image' => 'images/cyclone-installation.webp',
                'icon' => 'M12 3a9 9 0 109 9M12 7a5 5 0 105 5M12 11a1 1 0 101 1',
                'sort_order' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Roofing',
                'description' => 'Industrial roofing, ridge ventilators and thermal roof insulation built to last.',
                'image' => 'images/roof-ventilators.webp',
                'icon' => 'M3 12l9-8 9 8M5 10v10h14V10',
                'sort_order' => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Boiler Installations',
                'description' => 'Complete industrial boiler setup, refractory lining and commissioning.',
                'image' => 'images/boiler-installation.webp',
                'icon' => 'M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z',
                'sort_order' => 4,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Pipe & Boiler Cladding',
                'description' => 'Clean aluminium & stainless cladding protecting insulated pipes and vessels.',
                'image' => 'images/industrial-cladding.webp',
                'icon' => 'M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3z',
                'sort_order' => 5,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Soundproofing',
                'description' => 'Acoustic insulation for generator rooms, studios, halls and plant spaces.',
                'image' => 'images/hero-roof-insulation.webp',
                'icon' => 'M11 5L6 9H2v6h4l5 4V5zM15.5 8.5a5 5 0 010 7M19 5a9 9 0 010 14',
                'sort_order' => 6,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('why_choose_cards');
    }
};
