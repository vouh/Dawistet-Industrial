<?php

// Business details and page content shared by the public site and the admin.

return [

    'company' => 'Dawistet Technology Industrial Limited',
    'phone' => '0755 522 218',
    'phone_intl' => '254755522218',
    'email' => 'dawistettechnologyindustrial@gmail.com',
    'location' => 'Nairobi, Kenya',

    // Public address of the live site, used in links shared with new admins.
    'live_url' => env('SITE_LIVE_URL', 'https://dawistetindustrial.com'),

    // Website credit shown in the footer and on the admin sign-in page.
    'powered_by' => ['name' => 'Spectre Tech Limited', 'url' => env('POWERED_BY_URL', 'https://spectretechltd.com')],

    // First admin account, created by `php artisan db:seed`.
    'admin' => [
        'name' => env('ADMIN_NAME', 'Dawistet Admin'),
        'email' => env('ADMIN_EMAIL', 'admin@dawistet.co.ke'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    'nav' => [
        'home' => 'Home',
        'about' => 'About',
        'products' => 'Products',
        'services' => 'Services',
        'projects' => 'Projects',
        'contact' => 'Contact',
    ],

    // Options for the quote form's "I'm interested in" field.
    'interests' => [
        'Materials' => ['Thermal insulation', 'Refractory materials', 'Acoustic insulation', 'Insulation accessories'],
        'Installation' => ['Boiler installation', 'Industrial cladding', 'Cyclone installation', 'Pizza oven / fireplace', 'Incinerator', 'Roofing & ventilation'],
        '' => ['Something else'],
    ],

    'services' => [
        [
            'id' => 'boilers',
            'title' => 'Boiler Installation',
            'summary' => 'Boiler-related installation work, including insulation and refractory requirements.',
            'text' => 'Boiler-related installation work, including the insulation and refractory requirements that keep it efficient and safe.',
            'image' => 'images/boiler-installation.webp',
            'alt' => 'Crew insulating the shell of a large industrial boiler',
            'points' => ['Firebox refractory lining', 'Shell & steam line insulation', 'Door seals with ceramic rope'],
        ],
        [
            'id' => 'cladding',
            'title' => 'Industrial Cladding',
            'summary' => 'Protective, finished cladding over insulation on pipework, vessels, ducts and plant.',
            'text' => 'Protective, finished cladding over insulation on pipework, vessels, ducts and plant — sealing out weather and damage.',
            'image' => 'images/industrial-cladding.webp',
            'alt' => 'Aluminium cladding over insulated ductwork in a plant room',
            'points' => ['Aluminium & galvanised sheet', 'Pipework, vessels, ducts', 'Indoor & outdoor plant'],
        ],
        [
            'id' => 'cyclones',
            'title' => 'Cyclone Installation',
            'summary' => 'Dust-collection cyclones fabricated, fitted and insulated for process plant.',
            'text' => 'Cyclone separators installed and insulated for dust collection and process air handling.',
            'image' => 'images/cyclone-installation.webp',
            'alt' => 'Cyclone dust collector with its extraction fan outside a plant',
            'points' => [],
        ],
        [
            'id' => 'ovens',
            'title' => 'Pizza Ovens & Fireplaces',
            'summary' => 'Built and installed with the right refractory materials for long, even heat.',
            'text' => 'Built and installed with suitable refractory materials — fire bricks, castables and ceramic fibre — for even, lasting heat.',
            'image' => 'images/23.webp',
            'alt' => 'Wood-fired oven',
            'points' => [],
        ],
        [
            'id' => 'incinerators',
            'title' => 'Incinerators',
            'summary' => 'Refractory-lined incinerator chambers built for continuous high-temperature duty.',
            'text' => 'Refractory-lined incinerator chambers using Maxheat castables and fire bricks rated for continuous high-temperature duty.',
            'image' => 'images/24.webp',
            'alt' => 'Fire-brick incinerator chamber built by Dawistet',
            'points' => [],
        ],
        [
            'id' => 'roofing',
            'title' => 'Roofing & Ventilation',
            'summary' => 'Industrial and commercial roofing, including turbine roof ventilators.',
            'text' => 'Roofing installation for industrial and commercial buildings, including turbine roof ventilators and under-roof insulation.',
            'image' => 'images/44.webp',
            'alt' => 'Turbine roof ventilator',
            'points' => [],
        ],
        [
            'id' => 'insulation',
            'title' => 'Insulation & Refractory Lining',
            'summary' => null, // not listed on the home page
            'text' => 'Thermal and acoustic insulation fitted to furnaces, kilns, ducts, pipework and plant rooms — matched to the right temperature rating.',
            'image' => 'images/18.webp',
            'alt' => 'Technician fitting insulation',
            'points' => [],
        ],
    ],

    // Projects gallery. `span` is the tile's size in the 6-column grid.
    'projects' => [
        ['tag' => 'Ovens & Fireplaces', 'title' => 'Fireplaces & Pizza Ovens', 'text' => 'Built and installed with suitable refractory materials.', 'ghost' => 'Pizza oven', 'span' => 'md:col-span-4 md:row-span-2', 'image' => 'images/22.webp', 'alt' => 'Mosaic-tiled pizza oven built with refractory materials'],
        ['tag' => 'Roofing', 'title' => 'Roofing Insulation', 'ghost' => 'Roofing', 'span' => 'md:col-span-2', 'image' => 'images/53.webp', 'alt' => 'Insulated warehouse roof with skylights'],
        ['tag' => 'Roofing', 'title' => 'Roof Ventilation', 'ghost' => 'Ventilation', 'span' => 'md:col-span-2', 'image' => 'images/10.webp', 'alt' => 'Turbine roof ventilator installed on industrial roof'],
        ['tag' => 'Incinerators', 'title' => 'Steel Incinerator', 'ghost' => 'Incinerator', 'span' => 'md:col-span-3', 'image' => 'images/11.webp', 'alt' => 'Steel-cased incinerator with chimney'],
        ['tag' => 'Insulation', 'title' => 'Duct Insulation & Cladding', 'ghost' => 'Ductwork', 'span' => 'md:col-span-3', 'image' => 'images/40.webp', 'alt' => 'Insulated and clad ductwork'],
        ['tag' => 'Incinerators', 'title' => 'Brick Incinerator', 'ghost' => 'Incinerator', 'span' => 'md:col-span-2', 'image' => 'images/42.webp', 'alt' => 'Technician finishing a fire-brick incinerator'],
        ['tag' => 'Refractory', 'title' => 'Incinerator Refractory Lining', 'ghost' => 'Refractory', 'span' => 'md:col-span-4', 'image' => 'images/51.webp', 'alt' => 'Fire-brick incinerator in a steel frame'],
    ],

];
