<?php
/**
 * SEO SETTINGS: titles, descriptions and share images for Google, WhatsApp, Facebook, X and LinkedIn.
 *
 * {brand}, {city} and {email} are filled in from includes/config.php.
 * Good lengths: title up to 60 characters, description 120 to 155 characters.
 */

return [

    // Your domain with https://, e.g. 'https://example.com'. Fill this in when the site goes live.
    // Empty = worked out from the address in the browser.
    'site_url' => '',

    // false = ask Google not to list the website (while you are still building it)
    'allow_indexing' => true,

    // Code from Google Search Console (only the value inside content="...")
    'google_verification' => '',

    'language' => 'en_US',

    // Photo shown when a link is shared: file in assets/images without .jpg, best at 1200 x 630.
    // Projects and articles use their own cover.
    'share_image' => 'share',

    'pages' => [
        'index.php' => [
            'title'       => '{brand} — Creative Agency in {city}',
            'description' => '{brand} is an independent creative agency in {city}. We build brand identities, websites, motion and campaigns for brands that want to be remembered.',
        ],
        'work.php' => [
            'title'       => 'Work: Branding, Web & Motion Projects — {brand}',
            'description' => 'See selected projects by {brand}: brand identities, websites, motion systems, campaigns and digital products, each with the idea and the results.',
        ],
        'studio.php' => [
            'title'       => 'Studio: Meet the Team — {brand}',
            'description' => 'Meet the people behind {brand}, a small independent creative studio in {city}. Our values, our team, and the awards on the shelf.',
        ],
        'services.php' => [
            'title'       => 'Services & Pricing — {brand}',
            'description' => 'Brand identity, websites, motion, campaigns, products and strategy. See how {brand} works, what each service includes and what projects cost.',
        ],
        'journal.php' => [
            'title'       => 'Journal: Design Essays & Notes — {brand}',
            'description' => 'Essays, process notes and studio stories from {brand} on web performance, motion design, naming and building brands for the internet.',
        ],
        'contact.php' => [
            'title'       => 'Contact: Start a Project — {brand}',
            'description' => 'Tell us what you’re making. Start a project with {brand} in {city}: send a short message and we reply within two working days.',
        ],

        // To give one project or article its own texts, add it like this:
        // 'project.php?slug=soft-machines' => ['title' => '...', 'description' => '...'],
    ],

    // All other projects and articles: filled in from data/projects.php and data/articles.php
    'project_title'       => '{title}: {category} Case Study — {brand}',
    'project_description' => '{summary} See the challenge, our approach and the results.',
    'article_title'       => '{title} — {brand}',
    'article_description' => '{summary} Read the {read} article in the {brand} journal.',
];
