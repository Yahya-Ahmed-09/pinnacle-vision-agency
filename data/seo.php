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

    // Photo shown when a link is shared: file in assets/images without .webp, best at 1200 x 630.
    // Projects and articles use their own cover.
    'share_image' => 'og-social-card',

    'pages' => [
        'index.php' => [
            'title'       => '{brand} — Web Design Agency in the USA',
            'description' => '{brand} is a US web design and digital marketing agency. We offer website development, logo design, SEO and brand development for businesses across America.',
        ],
        'work.php' => [
            'title'       => 'Work: Web Design & E-Commerce Projects — {brand}',
            'description' => 'See selected projects by {brand}: Shopify stores, WordPress websites, landing pages and custom e-commerce, each with the goal and the build.',
        ],
        'about.php' => [
            'title'       => 'About Us: Meet the Team — {brand}',
            'description' => 'Meet the team behind {brand}, a web design, SEO and branding agency serving the USA. Our values, our people and our recognition.',
        ],
        'services.php' => [
            'title'       => 'Services & Pricing — {brand}',
            'description' => 'Web design & development, logo design, digital marketing, SEO and brand development for US businesses. Compare {brand} packages and prices.',
        ],
        'journal.php' => [
            'title'       => 'Journal: Web, SEO & Brand Tips — {brand}',
            'description' => 'Practical notes from {brand} on web design, SEO, logo design, digital marketing and building brands that grow online.',
        ],
        'contact.php' => [
            'title'       => 'Contact: Start a Project — {brand}',
            'description' => 'Need a website, logo, SEO or marketing? Contact {brand}, serving the USA. Send a message and we reply within two business days.',
        ],

        // To give one project or article its own texts, add it like this:
        // 'project.php?slug=soft-machines' => ['title' => '...', 'description' => '...'],
    ],

    // All other projects and articles: filled in from data/projects.php and data/articles.php
    'project_title'       => '{title}: {category} Case Study — {brand}',
    'project_description' => '{summary} See the challenge, our approach and the results.',
    'article_title'       => '{title} — {brand}',
    'article_description' => '{summary} Read the {read} article in the {brand} journal.',

    // Service pages: filled in from data/service-pages.php
    'service_title'       => '{seo_title} — {brand}',
    'service_description' => '{seo_description}',
];
