<?php
/** Texts of the home page. */

return [
    'title'       => '{brand} — Web Design Agency in the USA',
    'description' => '{brand} is a US web design and digital marketing agency. We offer website development, logo design, SEO and brand development for businesses across America.',

    'hero' => [
        'lines'        => ["PINNACLE", "VISION©"], // giant title: empty = brand name, or your own two lines ['LEFT', 'RIGHT']
        'image'        => 'home-hero', // hero image (needs name-1920.webp)
        'top_left'     => '(Index) US web design agency',
        'bottom_left'  => '39.8283° N, 98.5795° W', // geographic center of the contiguous US
        'bottom_right' => 'Scroll to open ↓',
    ],

    'manifesto' => [
        'labels'  => ['(00) Manifesto', 'Est. 2014 — {city}'],
        'text'    => 'We’re a results-driven agency for American brands that want to be found, chosen and remembered.',
        'muted'   => 'Websites, logos, marketing and SEO built to grow.', // continues in grey
        'buttons' => ['About the agency' => 'about.php', 'Our services' => 'services.php'],
    ],

    'work'         => ['label' => '(01) Selected Work', 'title' => 'Recent projects', 'link' => ['work.php', 'All work ({count}) ↗']],
    'capabilities' => ['label' => '(02) Capabilities', 'title' => 'Five services that grow your brand', 'link' => ['services.php', 'Services ↗']],

    'clients' => ['Nothing Studio', 'Arc Mobility', 'Kinfolk', 'Oatside', 'Hypha Labs', 'Museo Nuevo'],

    'numbers_head' => ['label' => '(03) In numbers'],
    'numbers'      => [
        ['12', 'Years online'],
        ['140+', 'Projects shipped'],
        ['31', 'Awards & mentions'],
        ['9', 'People, one studio dog'],
    ],

    'playground' => ['label' => '(04) Playground', 'text' => 'Move your cursor. Good design should feel alive.'],
    // Photos that follow the cursor here and on the Studio page (needs name-512.webp)
    'trail_images' => ['light-beams', 'pink-geometry', 'prism', 'shellhouse', 'glitch', 'glass', 'soft-machines', 'copper-lab'],

    'journal' => ['label' => '(05) Journal', 'title' => 'Notes from the agency', 'link' => ['journal.php', 'All articles ↗']],

    'cta' => ['label' => '(06) Next', 'title' => 'Let’s grow your brand online.', 'button' => 'Start a project'],
];
