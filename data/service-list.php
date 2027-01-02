<?php
/**
 * The five services.
 * "slug" is the address of the service page: service.php?slug=seo (texts in service-pages.php).
 * "summary", "image" and "tags" feed the wheel; "text" and "details" feed
 * the list on the Services page.
 */

return [
    [
        'slug'    => 'web-design-development',
        'name'    => 'Web Design & Development',
        'summary' => 'Fast, responsive websites designed and developed in-house to convert.',
        'tags'    => ['UI/UX', 'Development', 'E-Commerce'],
        'image'   => 'studio-desk',
        'text'    => 'Custom, mobile-first websites built on WordPress or code, fast to load, easy to edit and ready for SEO from day one.',
        'details' => 'UI/UX · WordPress · E-Commerce · CMS',
    ],
    [
        'slug'    => 'logo-design',
        'name'    => 'Logo Design',
        'summary' => 'Memorable custom logos that hold up from favicon to billboard.',
        'tags'    => ['Concepts', 'Color', 'Files'],
        'image'   => 'service-logo-design',
        'hero_image' => 'service-logo-design-hero',
        'text'    => 'Original logo concepts, refined with you and delivered in every format you need, from favicon to signage.',
        'details' => 'Concepts · Type · Color · Files',
    ],
    [
        'slug'    => 'digital-marketing',
        'name'    => 'Digital Marketing',
        'summary' => 'Social media, paid ads and content that turn clicks into customers.',
        'tags'    => ['Social', 'Ads', 'Content'],
        'image'   => 'service-digital-marketing',
        'text'    => 'Social media management, Meta and Google Ads and content that brings in leads, tracked and reported monthly.',
        'details' => 'Social Media · Paid Ads · Content',
    ],
    [
        'slug'    => 'seo',
        'name'    => 'SEO',
        'summary' => 'Technical, on-page and local SEO that gets you found on Google.',
        'tags'    => ['Technical', 'On-Page', 'Local'],
        'image'   => 'service-seo',
        'text'    => 'Keyword research, technical fixes, on-page and local SEO that grow your Google rankings.',
        'details' => 'Audit · On-Page · Local · Content',
    ],
    [
        'slug'    => 'brand-development',
        'name'    => 'Brand Development',
        'summary' => 'Strategy, voice and visuals that keep every touchpoint consistent.',
        'tags'    => ['Strategy', 'Brand Voice', 'Guidelines'],
        'image'   => 'service-brand-development',
        'text'    => 'Positioning, messaging and a full visual identity, with clear brand guidelines.',
        'details' => 'Strategy · Messaging · Identity · Guidelines',
    ],
];
