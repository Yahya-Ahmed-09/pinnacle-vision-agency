<?php
/** Texts of the Studio page, including the team. */

return [
    'title'       => 'Studio — {brand}',
    'description' => 'Meet the people behind {brand}, an independent creative agency in {city}.',

    'label' => '(Studio) About us',
    'intro' => 'Nine people, one studio dog, zero beige.',
    'about' => [
        'label' => 'Est. 2014 — {city}',
        'lead'  => '{brand} started as a two-person side project in a Kreuzberg backroom. Twelve years later we’re still small on purpose: every project gets the people who sold it.',
        'text'  => 'We work with founders, museums, labs and the occasional big brand that wants to act like a small one. Remote-friendly, {city}-rooted, internet-native.',
    ],
    'image' => 'studio-shoot',

    'values_head' => ['label' => '(01) Values', 'title' => 'What we believe in'],
    'values'      => [
        ['Ideas over decoration', 'If it doesn’t mean something, it doesn’t ship. We start with the idea and let the craft serve it.'],
        ['Small team, big care', 'You talk to the people doing the work. No account managers, no hand-offs, no telephone game.'],
        ['Motion is meaning', 'Things on screens move. We design how they move with the same care as how they look.'],
        ['Leave it better', 'Every project ends with a system your team can run — documented, named and easy to change.'],
    ],

    // ID badges. "photo" and "cover" are files in assets/images (without .jpg).
    'team_head' => ['label' => '(02) Team', 'title' => 'Grab a pass. Throw it around.'],
    'team'      => [
        ['name' => 'Mika Lindqvist', 'role' => 'Creative Director', 'photo' => 'team-mika-lindqvist', 'cover' => 'prism'],
        ['name' => 'Ada Okafor', 'role' => 'Design Lead', 'photo' => 'team-ada-okafor', 'cover' => 'pink-geometry'],
        ['name' => 'Jonas Weber', 'role' => 'Technical Director', 'photo' => 'team-jonas-weber', 'cover' => 'glitch'],
        ['name' => 'Lea Marchetti', 'role' => 'Motion Designer', 'photo' => 'team-lea-marchetti', 'cover' => 'copper-lab'],
    ],
    'team_tip' => 'Tip: drag a card and let go. Press Enter on a focused card to flip it.',
    'pass'     => ['title' => '{brand} — Studio Pass 2026', 'badge' => 'Pass', 'back_title' => 'ID©', 'back_text' => 'If found, please return to the internet.'],

    'awards_head' => ['label' => '(03) Recognition', 'title' => 'Shiny things on the shelf'],
    'awards'      => [
        ['Awwwards', 'Site of the Day', 'Shellhouse', '2025'],
        ['ADC Germany', 'Gold — Motion', 'Lumen', '2024'],
        ['Type Directors Club', 'Certificate of Excellence', 'Soft Machines', '2026'],
        ['CSS Design Awards', 'Best UI', 'Nº 7 Objects', '2026'],
        ['Red Dot', 'Brand & Communication', 'Copper Lab', '2024'],
    ],

    'culture' => ['label' => '(04) Culture', 'text' => 'Culture is what happens between deadlines.'],
];
