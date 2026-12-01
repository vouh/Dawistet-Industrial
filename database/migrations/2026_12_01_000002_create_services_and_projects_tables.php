<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Services and projects move from config/site.php into the database so they can be managed in the admin.
 * The tables start with the content the site already showed.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique(); // anchor on the Services page, e.g. /services#boilers
            $table->string('title');
            $table->string('summary')->nullable(); // shown on the home page; null = not listed there
            $table->text('text');
            $table->text('points')->nullable();    // JSON list of bullet points
            $table->string('image')->nullable();   // external URL, images/… site photo, or path on the public disk
            $table->string('alt')->nullable();
            $table->string('status', 16)->default('published')->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('tag', 60);
            $table->string('title');
            $table->string('text')->nullable();
            $table->string('image')->nullable();
            $table->string('alt')->nullable();
            $table->string('size', 16)->default('small'); // tile size in the gallery grid
            $table->string('status', 16)->default('published')->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        $now = now();

        DB::table('services')->insert(array_map(fn ($s, $i) => [
            'slug' => $s[0], 'title' => $s[1], 'summary' => $s[2], 'text' => $s[3], 'image' => $s[4], 'alt' => $s[5],
            'points' => json_encode($s[6] ?? [], JSON_UNESCAPED_UNICODE), 'status' => 'published', 'sort_order' => $i + 1,
            'created_at' => $now, 'updated_at' => $now,
        ], self::SERVICES, array_keys(self::SERVICES)));

        DB::table('projects')->insert(array_map(fn ($p, $i) => [
            'tag' => $p[0], 'title' => $p[1], 'text' => $p[2], 'size' => $p[3], 'image' => $p[4], 'alt' => $p[5],
            'status' => 'published', 'sort_order' => $i + 1, 'created_at' => $now, 'updated_at' => $now,
        ], self::PROJECTS, array_keys(self::PROJECTS)));
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
        Schema::dropIfExists('services');
    }

    // [slug, title, home page summary, text, image, alt, points]
    private const SERVICES = [
        ['boilers', 'Boiler Installation',
            'Boiler-related installation work, including insulation and refractory requirements.',
            'Boiler-related installation work, including the insulation and refractory requirements that keep it efficient and safe.',
            'images/boiler-installation.webp', 'Crew insulating the shell of a large industrial boiler',
            ['Firebox refractory lining', 'Shell & steam line insulation', 'Door seals with ceramic rope']],
        ['cladding', 'Industrial Cladding',
            'Protective, finished cladding over insulation on pipework, vessels, ducts and plant.',
            'Protective, finished cladding over insulation on pipework, vessels, ducts and plant — sealing out weather and damage.',
            'images/industrial-cladding.webp', 'Aluminium cladding over insulated ductwork in a plant room',
            ['Aluminium & galvanised sheet', 'Pipework, vessels, ducts', 'Indoor & outdoor plant']],
        ['cyclones', 'Cyclone Installation',
            'Dust-collection cyclones fabricated, fitted and insulated for process plant.',
            'Cyclone separators installed and insulated for dust collection and process air handling.',
            'images/cyclone-installation.webp', 'Cyclone dust collector with its extraction fan outside a plant'],
        ['ovens', 'Pizza Ovens & Fireplaces',
            'Built and installed with the right refractory materials for long, even heat.',
            'Built and installed with suitable refractory materials — fire bricks, castables and ceramic fibre — for even, lasting heat.',
            'images/23.webp', 'Wood-fired oven'],
        ['incinerators', 'Incinerators',
            'Refractory-lined incinerator chambers built for continuous high-temperature duty.',
            'Refractory-lined incinerator chambers using Maxheat castables and fire bricks rated for continuous high-temperature duty.',
            'images/24.webp', 'Fire-brick incinerator chamber built by Dawistet'],
        ['roofing', 'Roofing & Ventilation',
            'Industrial and commercial roofing, including turbine roof ventilators.',
            'Roofing installation for industrial and commercial buildings, including turbine roof ventilators and under-roof insulation.',
            'images/44.webp', 'Turbine roof ventilator'],
        ['insulation', 'Insulation & Refractory Lining',
            null,
            'Thermal and acoustic insulation fitted to furnaces, kilns, ducts, pipework and plant rooms — matched to the right temperature rating.',
            'images/18.webp', 'Technician fitting insulation'],
    ];

    // [tag, title, text, size, image, alt]
    private const PROJECTS = [
        ['Ovens & Fireplaces', 'Fireplaces & Pizza Ovens', 'Built and installed with suitable refractory materials.', 'large', 'images/22.webp', 'Mosaic-tiled pizza oven built with refractory materials'],
        ['Roofing', 'Roofing Insulation', null, 'small', 'images/53.webp', 'Insulated warehouse roof with skylights'],
        ['Roofing', 'Roof Ventilation', null, 'small', 'images/10.webp', 'Turbine roof ventilator installed on industrial roof'],
        ['Incinerators', 'Steel Incinerator', null, 'half', 'images/11.webp', 'Steel-cased incinerator with chimney'],
        ['Insulation', 'Duct Insulation & Cladding', null, 'half', 'images/40.webp', 'Insulated and clad ductwork'],
        ['Incinerators', 'Brick Incinerator', null, 'small', 'images/42.webp', 'Technician finishing a fire-brick incinerator'],
        ['Refractory', 'Incinerator Refractory Lining', null, 'wide', 'images/51.webp', 'Fire-brick incinerator in a steel frame'],
    ];
};
