<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

// The original catalogue. Re-running this replaces all products: php artisan db:seed --class=ProductSeeder
class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $img = fn (string $id) => "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w=900&q=80";

        $products = [
            ['thermal', 'Rockwool', '1513828583688-c52646db42da', 'Mineral wool',
                'Mineral wool insulation blankets for wrapping boilers, steam vessels, large pipework and hot-air ductwork.',
                'Boilers · Steam vessels · Hot-air ducts · Ovens · Plant surfaces'],
            ['thermal', 'Ceramic Fibre Blankets', '1504917595217-d4dc5ebe6122', 'Alumino-silicate',
                'Lightweight, flexible high-temperature fibre blankets for furnace linings and expansion joints. Standard rolls.',
                'Furnaces · Kilns · Boilers · Incinerators · Pizza ovens · Exhaust ducts'],
            ['thermal', 'Ceramic Boards', '1587293852726-70cdb56c2866', 'Rigid board',
                'Rigid, self-supporting high-temperature ceramic fibre boards with low thermal conductivity and flame resistance.',
                'Hot-face & backup linings · Boiler doors · Combustion chambers · Heat shields'],
            ['thermal', 'Fibreglass Blankets', '1504307651254-35680f356dfd', 'Glass wool',
                'Thermal and acoustic fibreglass insulation, offering heat resistance and acoustic absorption across roofs and HVAC ducts.',
                'Industrial & commercial roofing · HVAC ducts · Wall cavities · Ceilings'],
            ['thermal', 'PE Foam', '1621905251189-08b45d6a269e', 'Closed-cell',
                'Closed-cell polyethylene foam pipe insulation for chilled and hot water lines.',
                'Pipe insulation · Condensation control · Underlay'],
            ['thermal', 'Vermiculite', '1574757987642-5755f0839101', 'Loose-fill',
                'Exfoliated mineral for low thermal conductivity and lightweight loose-fill insulation.',
                'Oven & kiln bases · Cryogenic tanks · Chimney linings · Lightweight mixes'],
            ['thermal', 'Roof Ventilators', '1586528116311-ad8dd3c8310d', 'Turbine',
                'Wind-driven turbine ventilators that pull heat and stale air out of industrial and commercial buildings.',
                'Warehouses · Factories · Workshops'],
            ['refractory', 'Refractory Fire Bricks', '1541888946425-d81bb19240f5', '40% alumina',
                'Dense alumino-silicate fire bricks for lining furnaces, ovens, kilns and fireboxes.',
                'Pizza ovens · Fireplaces · Boiler fireboxes · Kilns · Incinerators'],
            ['refractory', 'Maxheat K', '1504917595217-d4dc5ebe6122', '1600°C',
                'High-alumina medium refractory castable rated up to 1600°C for demanding thermal processing linings.',
                'High-temperature furnaces · Kilns · Incinerators · Heating chambers', true],
            ['refractory', 'Maxheat A', '1558618666-fcd25c85cd64', '1750°C',
                'Extra-high-temperature refractory castable rated up to 1750°C for severe-duty industrial applications.',
                'Ultra-high-temp furnaces · Burner blocks · Critical thermal zones', true],
            ['refractory', 'Refractory Mortar & Cement', '1504307651254-35680f356dfd', 'Bonding',
                'Heat-resistant mortar and cement for laying and repairing fire brick linings.',
                'Brick laying · Joint repair · Patching'],
            ['refractory', 'Fondu Cement', '1574757987642-5755f0839101', 'Calcium aluminate',
                'Rapid-hardening calcium aluminate cement for heat- and chemical-resistant concrete.',
                'Fireplaces · Furnace bases · Heat-resistant concrete'],
            ['refractory', 'Perlite', '1587293852726-70cdb56c2866', 'Expanded',
                'Expanded volcanic glass for lightweight insulating refractory mixes.',
                'Insulating castables · Oven domes · Lightweight fill'],
            ['acoustic', 'Acoustic Foam', '1497366216548-37526070297c', 'Open-cell',
                'Sound-absorbing foam panels that cut reverberation and improve speech intelligibility.',
                'Studios · Plant rooms · Offices · Machine enclosures'],
            ['acoustic', 'Polyethylene Foam', '1581091226825-a6a2a5aee158', 'Impact & sound',
                'Durable foam for impact-noise reduction and vibration damping.',
                'Floor underlay · Machinery mounts · Partitions'],
            ['acoustic', 'Styrofoam', '1503387762-592deb58ef4e', 'EPS / XPS',
                'Rigid boards for combined thermal and sound control in walls and ceilings — protecting workers from noise-induced hearing loss.',
                'Walls · Ceilings · Cold rooms'],
            ['accessories', 'Armaflex', '1513828583688-c52646db42da', 'Elastomeric',
                'Flexible elastomeric insulation for HVAC and refrigeration pipework.',
                'Chilled water · Refrigeration · HVAC'],
            ['accessories', 'Ceramic Tape & Rope', '1530124566582-a618bc2615dc', 'High-temp seal',
                'High-temperature ceramic fibre tape and rope for sealing doors, flanges and joints.',
                'Oven & boiler doors · Flanges · Expansion joints'],
            ['accessories', 'Gaskets & Gland Packing', '1567789884554-0b844b597180', 'Sealing',
                'Industrial gaskets and gland packing for pumps, valves and flanged connections.',
                'Pumps · Valves · Flanges'],
            ['accessories', 'Cladding Sheets', '1590496793929-36417d3117de', 'Aluminium / GI',
                'Metal cladding to protect and finish insulation on pipework, vessels and ducts.',
                'Pipework · Vessels · Ducts · Outdoor plant'],
        ];

        Product::query()->delete();

        foreach ($products as $i => [$category, $name, $photo, $spec, $description, $uses]) {
            Product::create([
                'category' => $category,
                'name' => $name,
                'image' => $img($photo),
                'spec' => $spec,
                'description' => $description,
                'uses' => $uses,
                'is_hot' => $products[$i][6] ?? false,
                'status' => 'published',
                'sort_order' => $i + 1,
            ]);
        }
    }
}
