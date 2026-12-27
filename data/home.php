<?php
/** Texts of the home page. */

return [
    'title'       => '{brand} — Creative Agency',
    'description' => '{brand} is an independent creative agency building brands, websites and digital experiences for the weird, wonderful internet.',

    'hero' => [
        'lines'        => ["PINNACLE", "VISION©"], // giant title: empty = brand name, or your own two lines ['LEFT', 'RIGHT']
        'image'        => 'hero-stairs',
        'top_left'     => '(Index) Independent creative agency',
        'bottom_left'  => '52.5200° N, 13.4050° E',
        'bottom_right' => 'Scroll to open ↓',
    ],

    'manifesto' => [
        'labels'  => ['(00) Manifesto', 'Est. 2014 — {city}'],
        'text'    => 'We’re a small, stubborn studio for brands that would rather be remembered than liked.',
        'muted'   => 'Identities, websites and motion for the weird, wonderful internet.', // continues in grey
        'buttons' => ['About the studio' => 'studio.php', 'Our services' => 'services.php'],
    ],

    'work'         => ['label' => '(01) Selected Work', 'title' => 'Recent obsessions', 'link' => ['work.php', 'All work ({count}) ↗']],
    'capabilities' => ['label' => '(02) Capabilities', 'title' => 'Six things we’re annoyingly good at', 'link' => ['services.php', 'Services ↗']],

    'clients' => ['Nothing Studio', 'Arc Mobility', 'Kinfolk', 'Oatside', 'Hypha Labs', 'Museo Nuevo'],

    'numbers_head' => ['label' => '(03) In numbers'],
    'numbers'      => [
        ['12', 'Years online'],
        ['140+', 'Projects shipped'],
        ['31', 'Awards & mentions'],
        ['9', 'People, one studio dog'],
    ],

    'playground' => ['label' => '(04) Playground', 'text' => 'Move your cursor. Fridays are for side quests.'],
    // Photos that follow the cursor here and on the Studio page (needs name-512.jpg)
    'trail_images' => ['light-beams', 'pink-geometry', 'prism', 'shellhouse', 'glitch', 'glass', 'soft-machines', 'copper-lab'],

    'journal' => ['label' => '(05) Journal', 'title' => 'Notes from the studio', 'link' => ['journal.php', 'All articles ↗']],

    'cta' => ['label' => '(06) Next', 'title' => 'Let’s make the internet weirder.', 'button' => 'Start a project'],
];
