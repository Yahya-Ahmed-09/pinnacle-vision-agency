<?php
/**
 * Rules for search engines, also reachable as robots.txt.
 * Nothing is blocked here: Google must be able to open a page to see "noindex"
 * when allow_indexing is false in data/seo.php.
 */
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/seo.php';

header('Content-Type: text/plain; charset=utf-8');
echo "User-agent: *\nDisallow:\n\nSitemap: ", site_url(), "/sitemap.xml\n";
