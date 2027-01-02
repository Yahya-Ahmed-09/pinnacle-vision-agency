<?php
/**
 * BRAND SETTINGS
 *
 * Everything that makes the brand is in this file: name, colours, fonts, logo,
 * contact details, menu and social links. Change it here and the whole website
 * follows. Page texts are in the /data folder.
 */

return [

    /* ---------- Brand ---------- */

    'name' => 'PINNACLE VISION AGENCY',      // used everywhere, also where /data says {brand}
    'logo' => 'assets/images/White-Landscape-Logo.webp',                   // e.g. 'assets/images/logo.svg'; empty = the name as text. Shown in dark mode.
    'logo_light' => 'assets/images/Dark-Landscape-Logo.webp',              // dark version of the logo for light mode; empty = 'logo' in both modes
    'favicon' => 'assets/images/favicon.webp',                // e.g. 'assets/images/favicon.png'; empty = first letter on the accent colour
    'placeholder_image' => 'studio-desk',                     // shown wherever an image from /data is not uploaded yet (assets/images/<name>.webp)

    /* ---------- Colours ---------- */

    'default_theme' => 'auto',      // 'light', 'dark' or 'auto' (follows the visitor's device)

    'colors' => [
        'accent'      => '#CFFF02', // buttons, highlights, cursor
        'accent_dark' => '#B8E600', // the same in dark mode, usually a little brighter
        'on_accent'   => '#0c0c0c', // text on the accent colour

        'light' => [
            'background' => '#f2f1ee',
            'surface'    => '#e7e5e0', // cards and hovered rows
            'text'       => '#0c0c0c',
            'muted'      => '#6b6b6b', // secondary text
        ],
        'dark' => [
            'background' => '#0c0c0c',
            'surface'    => '#161616',
            'text'       => '#f2f1ee',
            'muted'      => '#8c8c8c',
        ],
    ],

    /* ---------- Fonts ---------- */

    // To use a Google font, paste its stylesheet address in 'google_fonts' and
    // put the font's name in 'font' (weights 400, 500 and 600 are used).
    'font'         => 'Geist',
    'font_mono'    => 'Geist Mono',  // small labels
    'google_fonts' => '',

    /* ---------- Contact details ---------- */

    'email'         => 'hello@internetdept.studio',
    'email_press'   => 'press@internetdept.studio',
    'email_jobs'    => 'jobs@internetdept.studio',
    'phone'         => '+49 30 1234 5678',
    'address'       => ['Torstraße 109', '10119 Berlin, Germany'],
    'city'          => 'USA',
    'time_zone'     => 'America/New_York', // clock on the home page
    'location_line' => 'USA — Nationwide',
    'status'        => 'Booking Q1 2027', // next to the orange dot in the header

    /* ---------- Contact form ---------- */

    'form_to'   => 'hello@internetdept.studio',   // where messages arrive
    'form_from' => 'website@internetdept.studio', // an address on your own domain

    /* ---------- Menu and links ---------- */

    // true = service pages live at services/web-design-development (needs the rules in .htaccess,
    // which XAMPP and Hostinger support). false = service.php?slug=web-design-development
    'pretty_urls' => true,

    'nav' => [
        'work.php'     => 'Work',
        'about.php'    => 'About',
        'services.php' => 'Services',
        'journal.php'  => 'Journal',
        'contact.php'  => 'Contact',
    ],

    'social' => [
        'Instagram' => 'https://instagram.com/',
        'LinkedIn'  => 'https://linkedin.com/',
        'Facebook'  => 'https://facebook.com/',
        'Behance'   => 'https://behance.net/',
    ],
];
