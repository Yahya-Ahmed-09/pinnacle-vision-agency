<?php
/** Texts of the Studio (About) page, including the team. */

return [
    'title'       => 'About Us: Meet the Team — {brand}',
    'description' => 'Meet the team behind {brand}, a web design, SEO and branding agency serving the USA. Our values, our people and our recognition.',

    'label' => '(Agency) About us',
    'intro' => 'One team, five services, zero guesswork.',
    'about' => [
        'label' => 'Est. 2014 — {city}',
        'lead'  => '{brand} is a creative and digital agency built on one belief: great design should also perform. Strategy, design, code and marketing sit under one roof.',
        'text'  => 'We work with startups, local businesses and growing brands across the USA that want websites, logos and marketing that bring in real customers.',
    ],
    'image' => 'studio-shoot',

    'values_head' => ['label' => '(01) Values', 'title' => 'What we believe in'],
    'values'      => [
        ['Results over decoration', 'If it doesn’t help your business grow, it doesn’t ship. Every design decision has a job to do.'],
        ['Direct, not distant', 'You talk to the people doing the work. No middlemen, no hand-offs, no lost messages.'],
        ['Data over guesswork', 'We track traffic, leads and sales, and let real numbers guide every next move.'],
        ['Built to last', 'Every project ends with a site and brand your team can run — documented and easy to update.'],
    ],

    // ID badges. "photo" and "cover" are files in assets/images (without .webp).
    'team_head' => ['label' => '(02) Team', 'title' => 'Meet the team. Grab a pass.'],
    'team'      => [
        ['name' => 'Mika Lindqvist', 'role' => 'Creative Director', 'photo' => 'team-mika-lindqvist', 'cover' => 'prism'],
        ['name' => 'Ada Okafor', 'role' => 'Web Developer', 'photo' => 'team-ada-okafor', 'cover' => 'pink-geometry'],
        ['name' => 'Jonas Weber', 'role' => 'SEO Lead', 'photo' => 'team-jonas-weber', 'cover' => 'glitch'],
        ['name' => 'Lea Marchetti', 'role' => 'Brand Designer', 'photo' => 'team-lea-marchetti', 'cover' => 'copper-lab'],
    ],
    'team_tip' => 'Tip: drag a card and let go. Press Enter on a focused card to flip it.',
    'pass'     => ['title' => '{brand} — Team Pass 2027', 'badge' => 'Pass', 'back_title' => 'ID©', 'back_text' => 'If found, please return to the agency.'],

    'awards_head' => ['label' => '(03) Recognition', 'title' => 'Awards & recognition'],
    'awards'      => [
        ['Awwwards', 'Site of the Day', 'Shellhouse', '2025'],
        ['ADC Germany', 'Gold — Motion', 'Lumen', '2024'],
        ['Type Directors Club', 'Certificate of Excellence', 'Soft Machines', '2026'],
        ['CSS Design Awards', 'Best UI', 'Nº 7 Objects', '2026'],
        ['Red Dot', 'Brand & Communication', 'Copper Lab', '2024'],
    ],

    'culture' => ['label' => '(04) Culture', 'text' => 'Great work comes from people who care.'],
];
