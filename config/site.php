<?php

// Business details and page content shared by the public site and the admin.

return [

    'company' => 'Dawistet Technology Industrial Limited',
    'phone' => '0755 522 218',
    'phone_intl' => '254755522218',
    // Call / talk-to-team line (detail pages, contact, header, footer). WhatsApp stays on phone_intl.
    'phone_team' => '0729 099 514',
    'phone_team_intl' => '254729099514',
    'email' => 'dawistettechnologyindustrial@gmail.com',
    'location' => 'Industrial Area, Nairobi, Kenya',
    'maps_url' => 'https://www.google.com/maps/place/Industrial+Area,+Nairobi/@-1.3102157,36.8739023,17z/data=!4m6!3m5!1s0x182f117c0ee5fdbf:0xd55946e437b6d67e!8m2!3d-1.3102157!4d36.8739023!16s%2Fg%2F1tjd1t1d?hl=en',
    'maps_embed_url' => 'https://www.google.com/maps?q=Industrial+Area,+Nairobi,+Kenya&z=15&output=embed',

    // Public address of the live site, used in links shared with new admins.
    'live_url' => env('SITE_LIVE_URL', 'https://dawistetindustrial.com'),

    // Social media links shown in the footer (fill in URLs when ready).
    'socials' => [
        'facebook' => env('SITE_FACEBOOK_URL', ''),
        'instagram' => env('SITE_INSTAGRAM_URL', ''),
        'tiktok' => env('SITE_TIKTOK_URL', ''),
    ],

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

    // Services and projects are managed in the admin (services and projects tables).
];
