<?php
/** List of all pages for search engines, also reachable as sitemap.xml. */
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/seo.php';

$pages = ['index.php' => ''];
foreach (array_keys(site('nav')) as $file) {
    $pages[$file] = '';
}
foreach (data('service-list') as $service) {
    $pages[service_url($service['slug'])] = '';
}
foreach (array_keys(data('projects')) as $slug) {
    $pages["project.php?slug=$slug"] = '';
}
foreach (data('articles') as $slug => $article) {
    $pages["article.php?slug=$slug"] = $article['date'];
}

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($pages as $page => $date): ?>
    <url><loc><?= e(page_url($page)) ?></loc><?= $date ? "<lastmod>$date</lastmod>" : '' ?></url>
<?php endforeach ?>
</urlset>
