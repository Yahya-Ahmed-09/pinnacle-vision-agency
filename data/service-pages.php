<?php
/**
 * Texts of the five service pages: service.php?slug=web-design-development and so on.
 * The key is the slug from service-list.php. Packages come from services.php.
 *
 * "facts"    [label, value] rows next to the intro
 * "keywords" the moving line under the photo
 * "body"     rows are [tag, text]; the tag is h2, h3 or p
 * "features" [title, text] cards under "What's included"
 * "steps"    [time, name, text] cards that stack while scrolling
 * "work"     project slugs from projects.php
 * "gallery"  two photos from assets/images (without .webp)
 */

return [
    'web-design-development' => [
        'seo_title'       => 'Web Design & Development Services in the USA',
        'seo_description' => 'Fast, SEO-ready websites for US businesses. {brand} designs and builds WordPress, WooCommerce and custom sites that win more leads.',
        'intro'    => 'Custom websites that load fast, look sharp on every screen and turn visitors into customers. Designed and developed in-house, from a five-page site to a full online store.',
        'facts'    => [
            ['Timeline', '1–10 weeks'],
            ['Starting at', 'From $1,499'],
            ['Built on', 'WordPress, WooCommerce, Shopify, PHP'],
            ['Best for', 'Service businesses, startups and online stores'],
        ],
        'keywords' => ['Custom Web Design', 'WordPress Development', 'WooCommerce', 'Shopify', 'Responsive Design', 'Core Web Vitals', 'On-Page SEO', 'Landing Pages'],
        'body'     => [
            ['h2', 'A website that works as hard as you do'],
            ['p', 'Your website is often the first conversation a customer has with your business. If it loads slowly, looks dated on a phone or hides the next step, people leave and call a competitor. We design and build websites around one goal: making it easy for the right visitors to trust you and get in touch.'],
            ['h2', 'Designed for people, built for Google'],
            ['p', 'Every site starts with your customers, your services and the words they actually search. We plan the pages and structure first, then design and develop in-house with clean code, fast load times and on-page SEO in place before launch, so you are not paying to fix the basics later.'],
            ['h3', 'What you get'],
            ['p', 'A responsive, accessible website you can edit yourself, connected to Google Analytics and Search Console, with forms that send leads straight to your inbox or CRM.'],
        ],
        'gallery'  => ['glass', 'desk-gadgets'],
        'features' => [
            ['Custom design', 'Layouts designed for your brand and your customers, not a template everyone else is using.'],
            ['Mobile-first build', 'Every page is designed and tested on phones first, then on tablets and desktops.'],
            ['Speed & Core Web Vitals', 'Optimized images, lean code and smart caching for fast load times and better rankings.'],
            ['SEO-ready structure', 'Clean URLs, titles, meta descriptions, headings and schema set up from day one.'],
            ['Easy content editing', 'WordPress or a custom CMS, with a short video guide so your team can update pages.'],
            ['E-commerce & integrations', 'WooCommerce or Shopify stores, payments, booking tools and CRM connections.'],
        ],
        'steps'    => [
            ['Week 1', 'Discover', 'We learn your business, customers and goals, review competitors and plan the sitemap and key pages.'],
            ['Weeks 1–3', 'Design', 'Wireframes, then full page designs for desktop and mobile. You review early and give feedback in rounds.'],
            ['Weeks 3–8', 'Develop', 'We build the site, add your content, set up SEO and test on real devices and browsers.'],
            ['Launch', 'Launch & Support', 'We go live, connect analytics, train your team and stay on for post-launch support.'],
        ],
        'work'     => ['maze-real-estate', 'noht'],
        'faq'      => [
            ['title' => 'How much does a website cost?', 'text' => 'Our websites start at $1,499 for a small business site. Larger custom sites and online stores are priced on scope, and you get a clear quote before any work starts.', 'tags' => 'Pricing · Packages'],
            ['title' => 'How long does it take to build a website?', 'text' => 'Most small business websites take 1–5 weeks. Online stores and custom web apps usually take 6–10 weeks, depending on features and content.', 'tags' => 'Timeline'],
            ['title' => 'Do you build on WordPress?', 'text' => 'Yes. Most of our sites are built on WordPress because it is flexible and easy to edit. We also build custom PHP websites and Shopify or WooCommerce stores.', 'tags' => 'WordPress · Shopify · PHP'],
            ['title' => 'Will my website be mobile-friendly and SEO-ready?', 'text' => 'Always. Every site is responsive, tested on real phones and launched with on-page SEO basics, Google Analytics and Search Console in place.', 'tags' => 'Mobile · SEO'],
        ],
        'cta'      => ['title' => 'Ready for a website that brings in customers?', 'button' => 'Get a website quote'],
    ],

    'logo-design' => [
        'seo_title'       => 'Custom Logo Design Services in the USA',
        'seo_description' => 'Original logos for US startups and small businesses. {brand} delivers custom concepts, revision rounds and every file you need.',
        'intro'    => 'A logo people recognize at a glance and remember later. We design original marks from scratch, refine them with you and hand over every file you need for web, print and signage.',
        'facts'    => [
            ['Timeline', '3 days–3 weeks'],
            ['Starting at', 'From $349'],
            ['You get', 'AI, EPS, SVG, PDF, PNG and JPG files'],
            ['Best for', 'Startups, rebrands and small businesses'],
        ],
        'keywords' => ['Custom Logo Design', 'Wordmarks', 'Logo Icons', 'Monograms', 'Color Palettes', 'Typography', 'Vector Files', 'Brand Marks'],
        'body'     => [
            ['h2', 'Simple, original and built to last'],
            ['p', 'A great logo is not the most detailed one. It is the one that stays clear on a phone screen, a storefront sign and an embroidered shirt. We design every concept from scratch, with no templates or stock icons, so your mark belongs to you alone.'],
            ['h2', 'A process you can follow'],
            ['p', 'We start with a short questionnaire or call about your business, audience and competitors. Then we sketch, explore and present original concepts with the thinking behind each one. You pick a direction, we refine it together, and you receive the final files with full ownership.'],
            ['h3', 'Every format you need'],
            ['p', 'Color, black and white and inverted versions in vector and web formats, sized for social media, your website and print.'],
        ],
        'gallery'  => ['prism', 'light-beams'],
        'features' => [
            ['Original concepts', 'Every logo is drawn from scratch for your business. No templates, no clip art.'],
            ['Research first', 'We look at your market and competitors so your logo stands out where it matters.'],
            ['Revision rounds', 'Clear rounds of feedback to refine the chosen concept until it feels right.'],
            ['Color & typography', 'A color palette and font pairing that work with your logo across every channel.'],
            ['All file formats', 'AI, EPS, SVG, PDF, PNG and JPG files for web, print and signage.'],
            ['Full ownership', 'Once the project is paid, the copyright of your final logo is transferred to you.'],
        ],
        'steps'    => [
            ['Days 1–2', 'Brief', 'A questionnaire or call about your business, audience, style and competitors.'],
            ['Days 2–7', 'Concepts', 'We sketch and design original logo concepts and present them with the reasoning behind each one.'],
            ['Week 2', 'Refine', 'You choose a direction and we refine it through your revision rounds.'],
            ['Delivery', 'Final Files', 'Final logo files, color codes and fonts, plus a mini brand guide on the Premium package.'],
        ],
        'work'     => [], // add project slugs from data/projects.php to show related work
        'faq'      => [
            ['title' => 'How many logo concepts will I get?', 'text' => 'Between 2 and 6 original concepts, depending on your package. Each one is a different creative direction, not small variations of the same idea.', 'tags' => 'Concepts · Packages'],
            ['title' => 'What files do I receive?', 'text' => 'Vector files (AI, EPS, SVG, PDF) for print and signage, plus PNG and JPG files for web and social media, in color and black and white versions.', 'tags' => 'Files · Formats'],
            ['title' => 'Do I own my logo?', 'text' => 'Yes. After the final payment, the full copyright of your final logo is transferred to you.', 'tags' => 'Ownership'],
            ['title' => 'Can you redesign my existing logo?', 'text' => 'Yes. We can refresh an existing logo so it looks modern while keeping the recognition you have built, or start completely fresh.', 'tags' => 'Redesign'],
        ],
        'cta'      => ['title' => 'Let’s design a logo people remember.', 'button' => 'Start your logo'],
    ],

    'digital-marketing' => [
        'seo_title'       => 'Digital Marketing Services in the USA',
        'seo_description' => 'Social media, Meta Ads and Google Ads for US businesses. {brand} creates and runs campaigns that bring in leads, with clear reports.',
        'intro'    => 'Social media, paid ads and content that bring in real leads, not just likes. We plan, create and run your marketing every month, and show you exactly what is working.',
        'facts'    => [
            ['Billing', 'Monthly plans'],
            ['Starting at', '$599 / month'],
            ['Channels', 'Facebook, Instagram, LinkedIn, TikTok, Google'],
            ['Best for', 'Local businesses, e-commerce and B2B brands'],
        ],
        'keywords' => ['Social Media Management', 'Facebook Ads', 'Instagram Ads', 'Google Ads', 'Content Creation', 'Retargeting', 'Email Marketing', 'Analytics'],
        'body'     => [
            ['h2', 'Marketing that ties back to a goal'],
            ['p', 'Posting every day and boosting at random keeps you busy, but it rarely grows a business. We start with one clear goal per campaign, such as calls, bookings or sales, and build the content, targeting and budget around it.'],
            ['h2', 'Content, ads and reporting in one place'],
            ['p', 'Our team creates your posts, reels and ads, manages your accounts and runs your Meta and Google campaigns. Every month you get a simple report on reach, clicks, leads and cost per lead, plus our plan for the month ahead.'],
            ['h3', 'Your ad budget stays yours'],
            ['p', 'Ad spend is paid directly to Meta or Google from your own account, so you always keep control and full visibility of every dollar.'],
        ],
        'gallery'  => ['glitch', 'shellhouse'],
        'features' => [
            ['Strategy & calendar', 'A monthly plan and content calendar you approve before anything goes live.'],
            ['Content creation', 'Branded posts, reels and short videos with captions and hashtag research.'],
            ['Paid ads management', 'Meta and Google Ads set up, written, designed and optimized every month.'],
            ['Targeting & retargeting', 'Reach the right audience, then bring back people who visited but did not buy.'],
            ['Conversion tracking', 'Pixel and conversion setup, so every lead and sale can be traced to a campaign.'],
            ['Clear reporting', 'Monthly or bi-weekly reports in plain English, with the numbers that matter.'],
        ],
        'steps'    => [
            ['Week 1', 'Audit & Plan', 'We review your accounts, competitors and past results, then set goals and a content plan.'],
            ['Week 2', 'Create', 'Posts, reels and ad creatives are produced and sent to you for approval.'],
            ['Ongoing', 'Launch & Manage', 'We publish, run ads, reply to comments and messages and adjust budgets as results come in.'],
            ['Monthly', 'Report & Improve', 'You get a clear report and a plan to improve results next month.'],
        ],
        'work'     => [], // add project slugs from data/projects.php to show related work
        'faq'      => [
            ['title' => 'Is ad spend included in the monthly fee?', 'text' => 'No. Your monthly fee covers strategy, content and management. Ad spend is paid directly to Meta or Google from your own account.', 'tags' => 'Ads · Budget'],
            ['title' => 'Which platforms do you manage?', 'text' => 'Facebook, Instagram, LinkedIn, TikTok and Google Ads. We recommend the platforms where your customers actually spend their time.', 'tags' => 'Platforms'],
            ['title' => 'How soon will I see results?', 'text' => 'Paid ads can bring in leads within the first weeks. Organic social media grows more slowly and usually needs a few months of consistent posting.', 'tags' => 'Results'],
            ['title' => 'Do I approve content before it goes live?', 'text' => 'Yes. You see every post and ad in the monthly content calendar and approve it before we publish anything.', 'tags' => 'Approval'],
        ],
        'cta'      => ['title' => 'Ready to turn clicks into customers?', 'button' => 'Plan my marketing'],
    ],

    'seo' => [
        'seo_title'       => 'SEO Services in the USA: Local & Technical SEO',
        'seo_description' => 'Local, technical and content SEO for US businesses. {brand} helps you rank higher on Google, get more calls and grow organic traffic.',
        'intro'    => 'Show up when customers search for what you do. We fix the technical issues, optimize your pages and publish content that helps your business climb Google results month after month.',
        'facts'    => [
            ['Billing', 'Monthly plans'],
            ['Starting at', '$499 / month'],
            ['Covers', 'Local, technical, content and AI search'],
            ['Best for', 'Local services, e-commerce and B2B'],
        ],
        'keywords' => ['Local SEO', 'Technical SEO', 'On-Page SEO', 'Google Business Profile', 'Keyword Research', 'Link Building', 'Schema Markup', 'AI Search (AEO)'],
        'body'     => [
            ['h2', 'Get found by people ready to buy'],
            ['p', 'Most customers search before they call. If your business is not on the first page of Google, or missing from the map results, those customers go to a competitor. Our SEO work focuses on the searches that bring in calls, bookings and sales, not just traffic.'],
            ['h2', 'Technical, on-page and content working together'],
            ['p', 'We start with a full audit of your website, then fix speed, crawling and indexing issues, optimize titles, headings and content, and build trust through quality links and local citations. We also structure your content so it can appear in AI-powered search answers.'],
            ['h3', 'No guesswork, no shortcuts'],
            ['p', 'Only white-hat methods that follow Google’s guidelines, with a monthly report showing your rankings, traffic and leads.'],
        ],
        'gallery'  => ['dark-room', 'lumen'],
        'features' => [
            ['SEO audit', 'A full review of your site’s technical health, content and competitors in month one.'],
            ['Keyword research', 'The searches your customers really use, mapped to the right pages on your site.'],
            ['Local SEO', 'Google Business Profile optimization, local citations and review guidance.'],
            ['Technical fixes', 'Speed, mobile usability, crawling, indexing and schema markup improvements.'],
            ['Content & links', 'SEO blog posts and white-hat link building that grow your authority.'],
            ['Monthly reporting', 'Rankings, traffic and leads tracked and explained every month.'],
        ],
        'steps'    => [
            ['Month 1', 'Audit & Research', 'A full SEO audit, keyword research and a clear 90-day plan.'],
            ['Months 1–2', 'Fix & Optimize', 'Technical fixes, on-page optimization and Google Business Profile updates.'],
            ['Months 2–6', 'Content & Authority', 'New content, link building and local citations to grow your rankings.'],
            ['Ongoing', 'Measure & Grow', 'Monthly reports, new opportunities and changes based on what the data shows.'],
        ],
        'work'     => [], // add project slugs from data/projects.php to show related work
        'faq'      => [
            ['title' => 'How long does SEO take to work?', 'text' => 'Most businesses see early movement in 2–3 months and stronger results in 4–6 months. Very competitive markets can take longer.', 'tags' => 'Timeline'],
            ['title' => 'Do you guarantee first-page rankings?', 'text' => 'No honest agency can guarantee rankings, because Google controls the results. What we commit to is the work: clear deliverables, white-hat methods and transparent monthly reports.', 'tags' => 'Rankings'],
            ['title' => 'What is local SEO?', 'text' => 'Local SEO helps your business show up in Google Maps and “near me” searches in the areas you serve, through your Google Business Profile, reviews and local listings.', 'tags' => 'Local SEO'],
            ['title' => 'What is AI search optimization?', 'text' => 'It means structuring your content so Google’s AI Overviews and AI assistants can understand it and mention your business in their answers.', 'tags' => 'AEO'],
        ],
        'cta'      => ['title' => 'Ready to climb the Google results?', 'button' => 'Get an SEO quote'],
    ],

    'brand-development' => [
        'seo_title'       => 'Brand Development Services in the USA',
        'seo_description' => 'Brand strategy, messaging and visual identity for US businesses. {brand} builds brands with clear positioning and usable guidelines.',
        'intro'    => 'A brand is more than a logo. We define what you stand for, how you sound and how you look, then turn it into a complete identity your whole team can use with confidence.',
        'facts'    => [
            ['Timeline', '1–8 weeks'],
            ['Starting at', 'From $999'],
            ['Includes', 'Strategy, identity and guidelines'],
            ['Best for', 'New businesses, rebrands and growing teams'],
        ],
        'keywords' => ['Brand Strategy', 'Positioning', 'Messaging', 'Visual Identity', 'Logo Suite', 'Brand Guidelines', 'Stationery', 'Social Templates'],
        'body'     => [
            ['h2', 'Clarity first, then design'],
            ['p', 'Strong brands are built on clear answers: who you serve, what makes you different and why customers should choose you. We work out those answers with you first, so every design choice that follows has a reason behind it.'],
            ['h2', 'One identity, everywhere'],
            ['p', 'From your logo, colors and typography to your tone of voice, social templates and stationery, we design a system that looks and sounds the same on your website, your vehicles, your invoices and your Instagram.'],
            ['h3', 'Built to be used'],
            ['p', 'Clear brand guidelines make it easy for your team, printers and partners to stay on brand without asking every time.'],
        ],
        'gallery'  => ['studio-shoot', 'no-7-objects'],
        'features' => [
            ['Brand strategy', 'Workshops and research to define your audience, positioning and promise.'],
            ['Messaging & voice', 'Tagline, mission, value statements and a tone of voice that fits your audience.'],
            ['Visual identity', 'Logo suite, color palette, typography, icons and imagery style.'],
            ['Brand collateral', 'Business cards, letterhead, flyers, presentations and social media templates.'],
            ['Brand guidelines', 'A clear guide that shows how to use every element correctly.'],
            ['Launch support', 'Help rolling the new brand out across your website, social media and print.'],
        ],
        'steps'    => [
            ['Week 1', 'Discover', 'A brand workshop, questionnaire and research into your market and competitors.'],
            ['Weeks 1–2', 'Define', 'Positioning, messaging and tone of voice, agreed with you before design starts.'],
            ['Weeks 2–5', 'Design', 'Logo suite, visual identity and key brand assets, refined through your feedback.'],
            ['Weeks 5–8', 'Launch', 'Brand guidelines, final files and support while the new brand rolls out.'],
        ],
        'work'     => [], // add project slugs from data/projects.php to show related work
        'faq'      => [
            ['title' => 'What is the difference between a logo and a brand?', 'text' => 'A logo is one mark. A brand is the full system around it: your positioning, message, voice, colors, typography and how it all shows up for customers.', 'tags' => 'Branding'],
            ['title' => 'Do you work on rebrands?', 'text' => 'Yes. We help established businesses refresh or fully rebuild their brand, keeping the recognition they have earned where it makes sense.', 'tags' => 'Rebrand'],
            ['title' => 'What are brand guidelines?', 'text' => 'A document that explains how to use your logo, colors, fonts, imagery and voice, so everyone who works on your brand keeps it consistent.', 'tags' => 'Guidelines'],
            ['title' => 'How long does brand development take?', 'text' => 'From 1–2 weeks for brand basics to 5–8 weeks for a full brand launch, depending on the package you choose.', 'tags' => 'Timeline'],
        ],
        'cta'      => ['title' => 'Ready to build a brand people trust?', 'button' => 'Start your brand'],
    ],
];
