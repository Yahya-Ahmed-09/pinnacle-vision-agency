<?php
/** Texts of the Services page. The six services themselves are in service-list.php. */

return [
    'title'       => 'Services — {brand}',
    'description' => 'Brand identity, websites, motion, campaigns, products and strategy by {brand}.',

    'label' => '(Services) What we do',
    'intro' => 'Six disciplines. One stubborn studio.',

    'details_head' => ['label' => '(01) In detail', 'title' => 'What’s in the box'],

    'steps_head' => ['label' => '(02) Process', 'title' => 'Four steps, no surprises'],
    'steps'      => [
        ['Week 1', 'Listen', 'Workshops, interviews and a lot of questions. We leave with a sharp brief and a shared language.'],
        ['Weeks 2–4', 'Shape', 'Concepts, directions and quick prototypes. You see work early and often — never just one big reveal.'],
        ['Weeks 4–10', 'Build', 'Design and development in short loops, tested on real devices with real content.'],
        ['Week 10+', 'Launch & Care', 'We ship, measure and stick around. Every project ends with documentation and a handover session.'],
    ],

    'plans_head' => ['label' => '(03) Engagement', 'title' => 'Ways to work with us'],
    'plans'      => [
        [
            'time' => '(2–4 weeks)', 'name' => 'Sprint', 'price' => 'From €12k',
            'text' => 'A focused burst: a logo refresh, a landing page or a launch film.',
            'list' => ['One clear deliverable', 'Two review rounds', 'Source files included'],
        ],
        [
            'time' => '(2–6 months)', 'name' => 'Project', 'price' => 'From €45k', 'featured' => true,
            'text' => 'Our sweet spot. A full identity, website or product, built end to end.',
            'list' => ['Dedicated core team', 'Weekly check-ins', 'Launch support'],
        ],
        [
            'time' => '(Ongoing)', 'name' => 'Partnership', 'price' => 'Monthly retainer',
            'text' => 'A creative department on call — for brands that ship constantly.',
            'list' => ['Priority scheduling', 'Shared Slack channel', 'Quarterly strategy days'],
        ],
    ],

    'faq_head' => ['label' => '(04) FAQ', 'title' => 'Questions we get a lot'],
    'faq'      => [
        [
            'title' => 'Do you work with early-stage startups?',
            'text'  => 'Yes — some of our favourite projects started with a pitch deck and a hunch. We offer sprint formats that fit tighter budgets.',
            'tags'  => 'Startups · Sprints',
        ],
        [
            'title' => 'Can we edit the website ourselves?',
            'text'  => 'Always. We build in Framer, set up the CMS with you and hand over a short video guide for your team.',
            'tags'  => 'Framer · CMS · Handover',
        ],
        [
            'title' => 'Where are you based?',
            'text'  => '{city}, with team members across Europe. We work with clients worldwide, mostly remote, sometimes on a plane.',
            'tags'  => '{city} · Remote',
        ],
        [
            'title' => 'How soon can you start?',
            'text'  => 'We usually book 4–6 weeks ahead. Smaller sprints can sometimes start sooner — just ask.',
            'tags'  => 'Availability',
        ],
    ],

    'cta' => ['label' => '(Next) Let’s talk', 'title' => 'Not sure what you need? That’s what the first call is for.', 'button' => 'Book an intro call'],
];
