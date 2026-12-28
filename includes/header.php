<?php
/** Page start. Set $page (a file from /data with "title" and "description") and $current (menu file) first. */
$current ??= '';
require_once __DIR__ . '/seo.php';
$entry = $project ?? $article ?? $service ?? null;
$meta  = seo($page, $entry, $slug ?? '');

// Pages in a sub-folder address (services/seo) need a <base> so that relative links still start at the site root.
$requestDir = rtrim(dirname(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) . 'x'), '/');
$scriptDir  = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
$needsBase  = $requestDir !== $scriptDir;
?>
<!doctype html>
<html lang="en" data-default-theme="<?= e(site('default_theme')) ?>">
<head>
    <meta charset="utf-8">
<?php if ($needsBase): ?>
    <base href="<?= e(site_url()) ?>/">
<?php endif ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($meta['title']) ?></title>
<?php if ($meta['description']): ?>
    <meta name="description" content="<?= e($meta['description']) ?>">
<?php endif ?>
    <meta name="robots" content="<?= $meta['index'] ? 'index, follow, max-image-preview:large' : 'noindex, nofollow' ?>">
<?php if ($meta['found']): ?>
    <link rel="canonical" href="<?= e($meta['url']) ?>">
    <meta property="og:type" content="<?= $meta['type'] ?>">
    <meta property="og:site_name" content="<?= e(site('name')) ?>">
    <meta property="og:locale" content="<?= e(data('seo')['language']) ?>">
    <meta property="og:url" content="<?= e($meta['url']) ?>">
    <meta property="og:title" content="<?= e($meta['title']) ?>">
    <meta property="og:description" content="<?= e($meta['description']) ?>">
<?php if ($meta['image']): ?>
    <meta property="og:image" content="<?= e($meta['image']) ?>">
    <meta property="og:image:width" content="<?= $meta['width'] ?>">
    <meta property="og:image:height" content="<?= $meta['height'] ?>">
    <meta property="og:image:alt" content="<?= e($entry['title'] ?? site('name')) ?>">
<?php endif ?>
<?php if ($meta['type'] === 'article'): ?>
    <meta property="article:published_time" content="<?= e($entry['date']) ?>">
<?php endif ?>
    <meta name="twitter:card" content="summary_large_image">
    <script type="application/ld+json"><?= seo_schema($meta, $entry) ?></script>
<?php endif ?>
<?php if (data('seo')['google_verification']): ?>
    <meta name="google-site-verification" content="<?= e(data('seo')['google_verification']) ?>">
<?php endif ?>
    <meta name="theme-color" content="<?= e(site('colors')['light']['background']) ?>">
    <link rel="icon" href="<?= e(favicon()) ?>">
<?php if (site('google_fonts')): ?>
    <link rel="stylesheet" href="<?= e(site('google_fonts')) ?>">
<?php endif ?>
    <style><?= brand_css() ?></style>
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <script src="<?= asset('js/main.js') ?>"></script>
</head>
<body>
<header class="site-header">
    <a class="wordmark" href="index.php">
<?php if (site('logo') && site('logo_light')): ?>
        <img class="logo-for-light" src="<?= e(site('logo_light')) ?>" alt="<?= e(site('name')) ?>">
        <img class="logo-for-dark" src="<?= e(site('logo')) ?>" alt="" aria-hidden="true">
<?php elseif (site('logo')): ?>
        <img src="<?= e(site('logo')) ?>" alt="<?= e(site('name')) ?>">
<?php else: ?>
        <?= e(site('name')) ?>©
<?php endif ?>
    </a>

    <nav class="main-nav" aria-label="Main">
<?php $i = 0; foreach (site('nav') as $href => $label): ?>
<?php if ($href === 'services.php'): ?>
<?php partial('mega-menu', ['label' => $label, 'number' => two_digits(++$i), 'active' => $current === $href]) ?>
<?php else: ?>
        <a href="<?= $href ?>"<?= $current === $href ? ' aria-current="page"' : '' ?>><span><?= e($label) ?></span><small><?= two_digits(++$i) ?></small></a>
<?php endif ?>
<?php endforeach ?>
    </nav>

    <div class="header-actions">
        <p class="status label"><span class="status-dot"></span><?= e(site('status')) ?></p>
        <button class="theme-toggle" type="button" aria-label="Switch to dark mode" aria-pressed="false">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" aria-hidden="true">
                <mask id="moon-mask">
                    <rect x="-4" y="-4" width="32" height="32" fill="white"/>
                    <circle class="moon-shadow" cx="16" cy="8" r="6" fill="black"/>
                </mask>
                <circle class="sun-core" cx="12" cy="12" r="4.5" fill="currentColor" mask="url(#moon-mask)"/>
                <g class="sun-rays" stroke="currentColor" stroke-width="1.6" stroke-linecap="round">
<?php for ($angle = 0; $angle < 360; $angle += 45): ?>
                    <line x1="12" y1="1.8" x2="12" y2="4.2" transform="rotate(<?= $angle ?> 12 12)"/>
<?php endfor ?>
                </g>
            </svg>
        </button>
        <button class="burger" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-menu"><span></span><span></span></button>
    </div>
</header>

<dialog class="mobile-menu" id="mobile-menu" aria-label="Menu">
    <button class="burger is-open" type="button" aria-label="Close menu"><span></span><span></span></button>
    <nav aria-label="Main">
<?php $i = 0; foreach (site('nav') as $href => $label): ?>
        <a href="<?= $href ?>"><span><?= e($label) ?></span><small>(<?= two_digits(++$i) ?>)</small></a>
<?php if ($href === 'services.php'): ?>
        <div class="mobile-sub">
<?php foreach (data('service-list') as $s => $item): ?>
            <a href="<?= e(service_url($item['slug'])) ?>"><small><?= two_digits($s + 1) ?></small><span><?= e($item['name']) ?></span></a>
<?php endforeach ?>
        </div>
<?php endif ?>
<?php endforeach ?>
    </nav>
    <div class="mobile-menu-foot">
        <span><?= e(site('location_line')) ?></span>
        <a href="mailto:<?= e(site('email')) ?>"><?= e(site('email')) ?></a>
    </div>
</dialog>

<main>
