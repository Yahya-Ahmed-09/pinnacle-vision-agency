<?php
/**
 * Journal articles, newest first.
 * The key is the slug: article.php?slug=ads-arent-a-strategy
 * "service" is the slug of the related service page (data/service-list.php).
 * Body rows are [tag, text]; the tag is h2, h3 or p.
 */

return [
    'a-slow-website-is-a-lost-customer' => [
        'title'    => 'A slow website is a lost customer',
        'category' => 'Web Design',
        'service'  => 'web-design-development', // service page this links to
        'date'     => '2026-09-18',
        'read'     => '6 min',
        'summary'  => 'Speed is the first impression you design — and Google is judging it too.',
        'cover'    => 'journal-website-speed',
        'body'     => [
            ['h2', 'Every second costs you'],
            ['p', 'Visitors leave slow pages before they read a word, and Google notices. Speed shapes trust, rankings and sales, so it is a design decision, not just a developer task.'],
            ['h2', 'What we do differently'],
            ['p', 'We set a speed budget before design starts, compress every image, load only what each page needs and test Core Web Vitals on real phones before launch.'],
            ['h3', 'The short version'],
            ['p', 'Fewer fonts, lighter images, cleaner code. The rest is discipline.'],
        ],
    ],
    'what-makes-a-great-logo-work' => [
        'title'    => 'What makes a great logo actually work?',
        'category' => 'Logo Design',
        'service'  => 'logo-design', // service page this links to
        'date'     => '2026-08-02',
        'read'     => '4 min',
        'summary'  => 'A good logo isn’t the most detailed one. It’s the one people remember at a glance.',
        'cover'    => 'studio-desk',
        'body'     => [
            ['h2', 'Simple wins'],
            ['p', 'The logos people remember are simple enough to sketch from memory. Every extra detail makes a mark harder to read, print and recognize.'],
            ['h2', 'Our test'],
            ['p', 'We shrink every concept to favicon size, print it in one color and view it from across the room. If it fails, it goes back to the sketchbook.'],
            ['h3', 'The takeaway'],
            ['p', 'A logo should work in black and white first. Color, motion and polish come after.'],
        ],
    ],
    'ads-arent-a-strategy' => [
        'title'    => 'Ads aren’t a strategy',
        'category' => 'Marketing',
        'service'  => 'digital-marketing', // service page this links to
        'date'     => '2026-06-11',
        'read'     => '5 min',
        'summary'  => 'Spending is easy. Knowing what works is the hard part.',
        'cover'    => 'journal-ads-strategy',
        'body'     => [
            ['h2', 'Likes don’t pay the bills'],
            ['p', 'Most businesses post often and boost at random. The likes come in but the leads don’t, because nothing ties the content to a goal.'],
            ['h2', 'A simple system'],
            ['p', 'We set one goal per campaign, track it from first click to inquiry and move budget to what actually works.'],
            ['h3', 'Start small'],
            ['p', 'One platform, one clear offer and one number to track are enough to see what really drives sales.'],
        ],
    ],
    'a-brand-is-more-than-a-logo' => [
        'title'    => 'A brand is more than a logo. Here’s why.',
        'category' => 'Branding',
        'service'  => 'brand-development', // service page this links to
        'date'     => '2026-04-27',
        'read'     => '7 min',
        'summary'  => 'Our brand development process, from the first workshop to guidelines your team can use.',
        'cover'    => 'journal-brand-identity',
        'body'     => [
            ['h2', 'Strategy first'],
            ['p', 'We start with who you serve, what you stand for and why customers should pick you over the rest.'],
            ['h2', 'Then we design it'],
            ['p', 'Logo, colors, type and tone of voice, each one built on the strategy, not on trends or guesswork.'],
            ['h3', 'The last mile'],
            ['p', 'We test the brand in real life — on a website, a social post and a business card — then write guidelines your team can follow.'],
        ],
    ],
];
