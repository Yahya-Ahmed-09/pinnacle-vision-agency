<?php
/** Texts of the Services page. The five services themselves are in service-list.php. */

return [
    'title'       => 'Services & Pricing — {brand}',
    'description' => 'Web design & development, logo design, digital marketing, SEO and brand development for US businesses. Compare {brand} packages and prices.',

    'label' => '(Services) What we do',
    'intro' => 'Five services. One focused agency.',

    // The Services mega menu in the header (on every page)
    'menu' => [
        'label'  => '(Services) What we do',
        'title'  => 'Five services. One focused agency.',
        'text'   => 'Websites, logos, marketing, SEO and branding for businesses across the USA.',
        'button' => 'All services & pricing',
        'cta'    => ['Not sure which fits?', 'Book an intro call'],
    ],

    'details_head' => ['label' => '(01) In detail', 'title' => 'What’s included'],

    'steps_head' => ['label' => '(02) Process', 'title' => 'Four steps, no surprises'],
    'steps'      => [
        ['Week 1', 'Discover', 'Calls, research and a lot of questions. We leave with a clear brief, goals and target keywords.'],
        ['Weeks 2–4', 'Design', 'Concepts, layouts and quick prototypes. You see work early and often — never just one big reveal.'],
        ['Weeks 4–10', 'Develop', 'Development, SEO setup and content in short loops, tested on real devices.'],
        ['Week 10+', 'Launch & Grow', 'We launch, track results and stay on. Every project ends with a handover and growth plan.'],
    ],

    /*
     * Packages: one tab per service, three cards per tab.
     * "plus" is the bold first line of the list ("Everything in Starter, plus:").
     * "featured" marks the highlighted card. "note" shows under that service's cards.
     */
    'plans_head' => ['label' => '(03) Packages', 'title' => 'Packages & pricing'],
    'packages'   => [
        [
            'service' => 'Web Design & Development',
            'plans'   => [
                [
                    'time' => '(1–2 weeks)', 'name' => 'Starter', 'price' => 'From $1,499',
                    'text' => 'A fast, mobile-friendly website to get your business online.',
                    'best' => 'New businesses and solo service providers',
                    'list' => ['Up to 5 custom-designed pages', 'Responsive on mobile, tablet & desktop', 'WordPress setup with easy editing', 'Contact form with email alerts', 'Google Map & click-to-call buttons', 'Basic on-page SEO (titles, meta, headings)', 'Google Analytics & Search Console setup', 'SSL & speed basics', '2 design revision rounds', '14 days of post-launch support'],
                ],
                [
                    'time' => '(3–5 weeks)', 'name' => 'Growth', 'price' => 'From $3,999', 'featured' => true,
                    'text' => 'A custom business website with a CMS, built to win inquiries.',
                    'best' => 'Growing local businesses that need more leads',
                    'plus' => 'Everything in Starter, plus:',
                    'list' => ['Up to 12 custom pages', 'Custom UI/UX design & wireframes', 'Blog and individual service pages', 'Lead forms linked to your email or CRM', 'Content upload for every page', 'Speed tuning for Core Web Vitals', 'On-page SEO & schema on every page', '3 design revision rounds', 'CMS training video', '30 days of support'],
                ],
                [
                    'time' => '(6–10 weeks)', 'name' => 'Premium', 'price' => 'From $7,999',
                    'text' => 'An online store or custom web app, designed and coded end to end.',
                    'best' => 'Online stores, booking sites and custom web apps',
                    'plus' => 'Everything in Growth, plus:',
                    'list' => ['Up to 25 pages or a full online store', 'WooCommerce or Shopify setup', 'Up to 100 products uploaded', 'Stripe & PayPal payment setup', 'Customer accounts & order emails', 'Custom features & third-party integrations', 'Advanced SEO & conversion tracking', 'Security hardening & daily backups', '4 design revision rounds', '90 days of priority support'],
                ],
            ],
        ],
        [
            'service' => 'Logo Design',
            'plans'   => [
                [
                    'time' => '(3–5 days)', 'name' => 'Starter', 'price' => 'From $349',
                    'text' => 'A clean, professional logo for new businesses and startups.',
                    'best' => 'Startups that need a professional mark fast',
                    'list' => ['Short discovery questionnaire', '2 original logo concepts', '2 revision rounds', 'Color and black & white versions', 'Transparent PNG, JPG & SVG files', 'Social media profile image sizes', 'Full copyright transfer'],
                ],
                [
                    'time' => '(1–2 weeks)', 'name' => 'Growth', 'price' => 'From $699', 'featured' => true,
                    'text' => 'A custom logo with the colors and fonts to match it.',
                    'best' => 'Small businesses building a lasting brand',
                    'plus' => 'Everything in Starter, plus:',
                    'list' => ['Discovery call & competitor review', '4 original logo concepts', '4 revision rounds', 'Horizontal & stacked layouts', 'Color palette with HEX, RGB & CMYK', 'Font pairing recommendation', 'Favicon & app icon', 'Editable source files (AI, EPS, PDF)'],
                ],
                [
                    'time' => '(2–3 weeks)', 'name' => 'Premium', 'price' => 'From $1,299',
                    'text' => 'A full logo suite with variations and a mini brand guide.',
                    'best' => 'Brands that need a complete, flexible logo system',
                    'plus' => 'Everything in Growth, plus:',
                    'list' => ['6 original logo concepts', '6 revision rounds', 'Primary logo, secondary logo & icon', 'Inverted & one-color versions', 'Business card design', 'Letterhead & email signature', 'Realistic logo mockups', 'Mini brand guide (PDF)'],
                ],
            ],
        ],
        [
            'service' => 'Digital Marketing',
            'note'    => 'Ad spend on Meta and Google is billed separately and paid directly by you. It is not included in the monthly fee.',
            'plans'   => [
                [
                    'time' => '(Monthly)', 'name' => 'Starter', 'price' => '$599 / month',
                    'text' => 'A steady social media presence for small businesses.',
                    'best' => 'Small businesses that want to post consistently',
                    'list' => ['2 platforms (e.g. Facebook & Instagram)', 'Profile setup & optimization', '12 custom-designed posts a month', 'Captions & hashtag research', 'Monthly content calendar for approval', 'Scheduling & publishing', 'Comment & DM replies on business days', 'Monthly performance report'],
                ],
                [
                    'time' => '(Monthly)', 'name' => 'Growth', 'price' => '$1,199 / month', 'featured' => true,
                    'text' => 'Social media plus paid ads to grow your reach and leads.',
                    'best' => 'Businesses ready to grow with paid ads',
                    'plus' => 'Everything in Starter, plus:',
                    'list' => ['3 platforms managed', '20 posts + 4 reels or short videos a month', 'Meta Ads (Facebook & Instagram) management', 'Ad copywriting & creative design', 'Audience targeting & retargeting', 'Pixel & conversion tracking setup', 'Monthly A/B testing of ads', 'Bi-weekly report & strategy call'],
                ],
                [
                    'time' => '(Monthly)', 'name' => 'Premium', 'price' => '$2,499 / month',
                    'text' => 'A full marketing team on call for brands ready to scale.',
                    'best' => 'Brands scaling across several channels',
                    'plus' => 'Everything in Growth, plus:',
                    'list' => ['Up to 5 platforms, incl. LinkedIn & TikTok', '30 posts + 8 reels a month', 'Google Ads (Search & Display) management', 'Email marketing: 2 campaigns a month', '1 landing page design per quarter', 'Competitor & trend monitoring', 'Dedicated marketing lead', 'Weekly check-ins + monthly strategy call'],
                ],
            ],
        ],
        [
            'service' => 'SEO',
            'plans'   => [
                [
                    'time' => '(Monthly)', 'name' => 'Starter', 'price' => '$499 / month',
                    'text' => 'Local SEO that helps nearby customers find you on Google.',
                    'best' => 'Local businesses that want more calls and map visits',
                    'list' => ['Full SEO audit in month one', 'Keyword research: 10 target keywords', 'Google Business Profile optimization', 'On-page SEO for up to 5 pages', 'Title tags, meta descriptions & headings', 'Local directory citations', 'Review-generation guidance', 'Monthly ranking & traffic report'],
                ],
                [
                    'time' => '(Monthly)', 'name' => 'Growth', 'price' => '$1,199 / month', 'featured' => true,
                    'text' => 'On-page, technical and content SEO for steady organic growth.',
                    'best' => 'Businesses targeting several services or markets',
                    'plus' => 'Everything in Starter, plus:',
                    'list' => ['25 target keywords', 'On-page SEO for up to 15 pages', 'Technical fixes: speed, crawling & indexing', 'Schema markup', 'AI search (AEO) optimization', '2 SEO blog posts a month (1,000+ words)', 'White-hat link building', 'Competitor gap analysis', 'Monthly report + strategy call'],
                ],
                [
                    'time' => '(Monthly)', 'name' => 'Premium', 'price' => '$2,499 / month',
                    'text' => 'Full-scale SEO for competitive markets and online stores.',
                    'best' => 'E-commerce sites and competitive national markets',
                    'plus' => 'Everything in Growth, plus:',
                    'list' => ['50+ target keywords', 'On-page SEO for up to 40 pages', '4 SEO blog posts a month', 'Advanced link building & digital PR', 'Product & category page SEO', 'Content strategy & topic clusters', 'Conversion (CRO) recommendations', 'Dedicated SEO specialist', 'Bi-weekly calls & live dashboard'],
                ],
            ],
        ],
        [
            'service' => 'Brand Development',
            'plans'   => [
                [
                    'time' => '(1–2 weeks)', 'name' => 'Starter', 'price' => 'From $999',
                    'text' => 'Brand basics for new businesses: look, voice and direction.',
                    'best' => 'New businesses getting the basics right',
                    'list' => ['Brand questionnaire & kickoff call', 'Brand positioning summary', 'Logo design (2 concepts, 2 revisions)', 'Color palette & typography', 'Brand style sheet (1–2 pages)', 'Social media profile kit', 'All logo files & full rights'],
                ],
                [
                    'time' => '(3–4 weeks)', 'name' => 'Growth', 'price' => 'From $2,499', 'featured' => true,
                    'text' => 'A complete brand identity your team can use everywhere.',
                    'best' => 'Businesses ready for a complete identity',
                    'plus' => 'Everything in Starter, plus:',
                    'list' => ['Brand strategy workshop', 'Target audience & competitor review', 'Tagline, mission & value statements', 'Logo suite (4 concepts, 4 revisions)', 'Icons, patterns & imagery style', 'Business card & letterhead', '6 social media templates', 'Brand guidelines (15–20 pages)'],
                ],
                [
                    'time' => '(5–8 weeks)', 'name' => 'Premium', 'price' => 'From $4,999',
                    'text' => 'A full brand launch, from strategy to stationery and social.',
                    'best' => 'Launches, rebrands and multi-location businesses',
                    'plus' => 'Everything in Growth, plus:',
                    'list' => ['Market & competitor research report', 'Brand story & tone-of-voice guide', 'Full stationery set', 'Flyer, brochure & presentation template', '12 social media templates', 'Website visual direction (homepage mockup)', 'Full brand guidelines (30+ pages)', 'Launch plan & 30 days of support'],
                ],
            ],
        ],
    ],

    'faq_head' => ['label' => '(04) FAQ', 'title' => 'Questions we get a lot'],
    'faq'      => [
        [
            'title' => 'Do you work with small businesses?',
            'text'  => 'Yes — startups and local businesses are some of our favorite clients. Our Starter packages are built for tighter budgets.',
            'tags'  => 'Startups · Starter',
        ],
        [
            'title' => 'Can we edit the website ourselves?',
            'text'  => 'Always. We build on an easy CMS like WordPress and hand over a short video guide for your team.',
            'tags'  => 'WordPress · CMS · Handover',
        ],
        [
            'title' => 'Where are you based?',
            'text'  => 'Across the USA. Our team works remotely with clients in every state, on your schedule and time zone.',
            'tags'  => 'USA · Remote',
        ],
        [
            'title' => 'How soon can you start?',
            'text'  => 'We usually book 2–4 weeks ahead. Starter packages can often start sooner — just ask.',
            'tags'  => 'Availability',
        ],
    ],

    'cta' => ['label' => '(Next) Let’s talk', 'title' => 'Not sure which package fits? The first call is for that.', 'button' => 'Book an intro call'],
];
