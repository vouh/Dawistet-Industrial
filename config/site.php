<?php

// Business details and page content shared by the public site and the admin.

return [

    'company' => 'Dawistet Technology Industrial Company',
    'phone' => '0755 522 218',
    'phone_intl' => '254755522218',
    'email' => 'dawitettechnologyindustrial@gmail.com',
    'location' => 'Nairobi, Kenya',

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
            'image' => 'https://images.unsplash.com/photo-1513828583688-c52646db42da?auto=format&fit=crop&w=1400&q=80',
            'alt' => 'Industrial boiler pipework',
            'points' => ['Firebox refractory lining', 'Shell & steam line insulation', 'Door seals with ceramic rope'],
        ],
        [
            'id' => 'cladding',
            'title' => 'Industrial Cladding',
            'summary' => 'Protective, finished cladding over insulation on pipework, vessels, ducts and plant.',
            'text' => 'Protective, finished cladding over insulation on pipework, vessels, ducts and plant — sealing out weather and damage.',
            'image' => 'https://images.unsplash.com/photo-1590496793929-36417d3117de?auto=format&fit=crop&w=1400&q=80',
            'alt' => 'Metal cladding on industrial plant',
            'points' => ['Aluminium & galvanised sheet', 'Pipework, vessels, ducts', 'Indoor & outdoor plant'],
        ],
        [
            'id' => 'cyclones',
            'title' => 'Cyclone Installation',
            'summary' => 'Dust-collection cyclones fabricated, fitted and insulated for process plant.',
            'text' => 'Cyclone separators installed and insulated for dust collection and process air handling.',
            'image' => 'https://images.unsplash.com/photo-1567789884554-0b844b597180?auto=format&fit=crop&w=1400&q=80',
            'alt' => 'Process plant with cyclone separators',
            'points' => [],
        ],
        [
            'id' => 'ovens',
            'title' => 'Pizza Ovens & Fireplaces',
            'summary' => 'Built and installed with the right refractory materials for long, even heat.',
            'text' => 'Built and installed with suitable refractory materials — fire bricks, castables and ceramic fibre — for even, lasting heat.',
            'image' => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?auto=format&fit=crop&w=1400&q=80',
            'alt' => 'Wood-fired oven',
            'points' => [],
        ],
        [
            'id' => 'incinerators',
            'title' => 'Incinerators',
            'summary' => 'Refractory-lined incinerator chambers built for continuous high-temperature duty.',
            'text' => 'Refractory-lined incinerator chambers using Maxheat castables and fire bricks rated for continuous high-temperature duty.',
            'image' => 'https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?auto=format&fit=crop&w=1400&q=80',
            'alt' => 'High-temperature combustion chamber',
            'points' => [],
        ],
        [
            'id' => 'roofing',
            'title' => 'Roofing & Ventilation',
            'summary' => 'Industrial and commercial roofing, including turbine roof ventilators.',
            'text' => 'Roofing installation for industrial and commercial buildings, including turbine roof ventilators and under-roof insulation.',
            'image' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1400&q=80',
            'alt' => 'Industrial warehouse roof',
            'points' => [],
        ],
        [
            'id' => 'insulation',
            'title' => 'Insulation & Refractory Lining',
            'summary' => null, // not listed on the home page
            'text' => 'Thermal and acoustic insulation fitted to furnaces, kilns, ducts, pipework and plant rooms — matched to the right temperature rating.',
            'image' => 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=1400&q=80',
            'alt' => 'Technician fitting insulation',
            'points' => [],
        ],
    ],

    // Projects gallery. `span` is the tile's size in the 6-column grid.
    'projects' => [
        ['tag' => 'Ovens & Fireplaces', 'title' => 'Fireplaces & Pizza Ovens', 'text' => 'Built and installed with suitable refractory materials.', 'ghost' => 'Pizza oven', 'span' => 'md:col-span-4 md:row-span-2', 'image' => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?auto=format&fit=crop&w=1200&q=80', 'alt' => 'Mosaic-tiled pizza oven built with refractory materials'],
        ['tag' => 'Cladding', 'title' => 'Industrial Cladding', 'ghost' => 'Cladding', 'span' => 'md:col-span-2', 'image' => 'https://images.unsplash.com/photo-1590496793929-36417d3117de?auto=format&fit=crop&w=1200&q=80', 'alt' => 'Industrial cladding over insulated plant'],
        ['tag' => 'Roofing', 'title' => 'Roof Ventilation', 'ghost' => 'Ventilation', 'span' => 'md:col-span-2', 'image' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1200&q=80', 'alt' => 'Turbine roof ventilator installed on industrial roof'],
        ['tag' => 'Process plant', 'title' => 'Cyclone Installation', 'ghost' => 'Cyclone', 'span' => 'md:col-span-3', 'image' => 'https://images.unsplash.com/photo-1567789884554-0b844b597180?auto=format&fit=crop&w=1200&q=80', 'alt' => 'Cyclone separator installation'],
        ['tag' => 'Insulation', 'title' => 'Duct Insulation & Cladding', 'ghost' => 'Ductwork', 'span' => 'md:col-span-3', 'image' => 'https://images.unsplash.com/photo-1513828583688-c52646db42da?auto=format&fit=crop&w=1200&q=80', 'alt' => 'Insulated and clad ductwork'],
        ['tag' => 'Boilers', 'title' => 'Boiler Works', 'ghost' => 'Boiler', 'span' => 'md:col-span-2', 'image' => 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=1200&q=80', 'alt' => 'Boiler insulation and refractory works'],
        ['tag' => 'Refractory', 'title' => 'Furnace & Kiln Linings', 'ghost' => 'Refractory', 'span' => 'md:col-span-4', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1200&q=80', 'alt' => 'Refractory brick lining of a furnace'],
    ],

];
