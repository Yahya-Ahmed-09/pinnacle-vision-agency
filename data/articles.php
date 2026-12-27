<?php
/**
 * Journal articles, newest first.
 * The key is the slug: article.php?slug=motion-is-a-brand-asset
 * Body rows are [tag, text]; the tag is h2, h3 or p.
 */

return [
    'slow-websites-are-a-design-decision' => [
        'title'    => 'Slow websites are a design decision',
        'category' => 'Essay',
        'date'     => '2026-09-18',
        'read'     => '6 min',
        'summary'  => 'Speed isn’t a dev ticket. It’s the first impression you design — or forget to.',
        'cover'    => 'dark-room',
        'body'     => [
            ['h2', 'Every millisecond is a mood'],
            ['p', 'Nobody remembers a site because it loaded fast. Everybody remembers the one that didn’t. Performance is a feeling before it is a metric, and that makes it a design problem.'],
            ['h2', 'What we do differently'],
            ['p', 'We set a weight budget before the first sketch, design with real content instead of placeholders, and treat every animation as something that has to earn its frames.'],
            ['h3', 'The short version'],
            ['p', 'Fewer fonts, smaller images, motion with purpose. The rest is discipline.'],
        ],
    ],
    'inside-the-studio-a-week-of-side-quests' => [
        'title'    => 'Inside the studio: a week of side quests',
        'category' => 'Studio',
        'date'     => '2026-08-02',
        'read'     => '4 min',
        'summary'  => 'Once a quarter we stop client work for a week and make something nobody asked for.',
        'cover'    => 'studio-desk',
        'body'     => [
            ['h2', 'Why we do it'],
            ['p', 'Side quests keep the studio curious. They’re where we test tools, break habits and find the ideas that end up in client work six months later.'],
            ['h2', 'This round'],
            ['p', 'A typeface made from parking-garage signage, a lanyard you can throw around a website, and a very serious study of how long a hover state should last.'],
            ['h3', 'What stuck'],
            ['p', 'Two of the experiments are already live on this site. Try grabbing the lanyards on the Studio page.'],
        ],
    ],
    'motion-is-a-brand-asset' => [
        'title'    => 'Motion is a brand asset',
        'category' => 'Motion',
        'date'     => '2026-06-11',
        'read'     => '5 min',
        'summary'  => 'Your logo has a voice. Motion decides how it speaks.',
        'cover'    => 'prism',
        'body'     => [
            ['h2', 'Static brands, moving world'],
            ['p', 'Most identities are still designed as if they’ll live on paper. Then they meet a screen and every team animates them differently.'],
            ['h2', 'A motion language'],
            ['p', 'We define timing, easing and behaviour the same way we define color and type: as tokens the whole company can use.'],
            ['h3', 'Start small'],
            ['p', 'Three curves, two durations and one signature move are enough to make a brand feel alive and consistent.'],
        ],
    ],
    'naming-things-is-hard' => [
        'title'    => 'Naming things is hard. Here’s how we do it.',
        'category' => 'Process',
        'date'     => '2026-04-27',
        'read'     => '7 min',
        'summary'  => 'Our naming process in five steps, from a wall of words to the one that survives trademark checks.',
        'cover'    => 'desk-gadgets',
        'body'     => [
            ['h2', 'Quantity first'],
            ['p', 'We start with hundreds of names, most of them terrible. That’s the point: good names hide behind bad ones.'],
            ['h2', 'Then we get picky'],
            ['p', 'Pronounceable, ownable, available, and a little bit strange. Every name on the shortlist has to pass all four.'],
            ['h3', 'The last mile'],
            ['p', 'We test the final three in context — on a business card, in a sentence, shouted across a room — before anyone falls in love.'],
        ],
    ],
];
