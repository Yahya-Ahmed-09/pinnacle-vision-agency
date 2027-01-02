<?php
/**
 * One service page, a child of the Services page: services/web-design-development
 * (or service.php?slug=web-design-development when pretty_urls is off in config.php).
 * Texts in data/service-pages.php, packages in data/services.php.
 */
require __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/seo.php';

$list  = data('service-list');
$pages = data('service-pages');
$slug  = is_string($_GET['slug'] ?? null) ? $_GET['slug'] : '';
$index = array_search($slug, array_column($list, 'slug'), true);
if ($index === false || !isset($pages[$slug])) {
    not_found();
}

// Old address service.php?slug=… moves for good to services/…, so Google keeps one address per page.
if (site('pretty_urls') && str_ends_with(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '', 'service.php')) {
    header('Location: ' . page_url(service_url($slug)), true, 301);
    exit;
}
$info     = $list[$index];
$content  = $pages[$slug];
$next     = $list[($index + 1) % count($list)];
$projects = data('projects');

// This service's packages from the Services page
$group = current(array_filter(data('services')['packages'], fn ($group) => $group['service'] === $info['name'])) ?: ['plans' => []];

// Used by the SEO tags in includes/header.php
$service = [
    'title'           => $info['name'],
    'category'        => 'Service',
    'summary'         => $content['seo_description'],
    'seo_title'       => $content['seo_title'],
    'seo_description' => $content['seo_description'],
    'cover'           => $info['hero_image'] ?? $info['image'],
    'faq'             => $content['faq'],
    'prices'          => array_map(fn ($plan) => (int) preg_replace('/\D/', '', $plan['price']), $group['plans']),
];

$page    = ['title' => $content['seo_title'] . ' — ' . site('name'), 'description' => $content['seo_description']];
$current = 'services.php';
require __DIR__ . '/includes/header.php';
?>
<section class="section case-intro service-intro">
    <div class="container">
        <div class="case-tags">
            <nav class="breadcrumb label" aria-label="Breadcrumb">
                <a class="text-link" href="index.php">Home</a><span aria-hidden="true">/</span>
                <a class="text-link" href="services.php">Services</a><span aria-hidden="true">/</span>
                <span aria-current="page"><?= e($info['name']) ?></span>
            </nav>
            <p class="label accent">(Service <?= two_digits($index + 1) ?>/<?= two_digits(count($list)) ?>)</p>
        </div>
        <h1 class="display" data-split><?= split_words($info['name']) ?></h1>
        <div class="case-summary">
            <div class="service-lead" data-reveal style="--reveal-y: 30px">
                <p class="lead"><?= e($content['intro']) ?></p>
                <div class="button-row">
<?php partial('button', ['href' => 'contact.php', 'label' => $content['cta']['button']]) ?>
<?php partial('button', ['href' => service_url($slug) . '#packages', 'label' => 'See packages', 'ghost' => true]) ?>
                </div>
            </div>
            <dl class="case-meta">
<?php foreach ($content['facts'] as $i => [$label, $value]): ?>
                <div data-reveal style="--reveal-y: 20px; --reveal-delay: <?= $i * 80 ?>ms">
                    <dt class="label muted"><?= e($label) ?></dt>
                    <dd class="body"><?= e($value) ?></dd>
                </div>
<?php endforeach ?>
            </dl>
        </div>
    </div>
</section>

<div class="cover case-cover" data-parallax><?= image($info['hero_image'] ?? $info['image'], $info['name'], '100vw', false) ?></div>

<div class="marquee service-marquee" data-marquee aria-label="<?= e(implode(', ', $content['keywords'])) ?>">
    <div class="marquee-track">
<?php for ($copy = 0; $copy < 3; $copy++): ?>
        <div class="marquee-group"<?= $copy ? ' aria-hidden="true"' : '' ?>>
<?php foreach ($content['keywords'] as $keyword): ?>
            <span><?= e($keyword) ?></span><span class="accent" aria-hidden="true">✳</span>
<?php endforeach ?>
        </div>
<?php endfor ?>
    </div>
</div>

<section class="section case-story">
    <div class="container case-story-grid">
        <div class="case-story-side">
            <p class="label muted">(01) Overview</p>
            <p class="label muted">Scroll to read ↓</p>
        </div>
        <div class="rich-text">
<?php foreach ($content['body'] as [$tag, $text]): ?>
            <<?= $tag ?>><?= e($text) ?></<?= $tag ?>>
<?php endforeach ?>
        </div>
    </div>
</section>

<section class="section case-block">
    <div class="container case-gallery">
<?php foreach ($content['gallery'] as $i => $name): ?>
        <div data-reveal style="--reveal-y: 40px; --reveal-delay: <?= $i * 100 ?>ms"><?= image($name, '', '(min-width: 810px) 50vw, 100vw') ?></div>
<?php endforeach ?>
    </div>
</section>

<section class="section section-follow">
    <div class="container">
<?php partial('section-head', ['label' => '(02) What’s included', 'title' => 'Everything your project needs']) ?>
        <div class="service-features">
<?php foreach ($content['features'] as $i => [$name, $text]): ?>
            <div class="service-feature" data-reveal style="--reveal-y: 30px; --reveal-delay: <?= ($i % 3) * 80 ?>ms">
                <p class="label accent">(<?= two_digits($i + 1) ?>)</p>
                <h3 class="subheading"><?= e($name) ?></h3>
                <p class="body"><?= e($text) ?></p>
            </div>
<?php endforeach ?>
        </div>
    </div>
</section>

<section class="section section-follow services-process">
    <div class="container">
<?php partial('section-head', ['label' => '(03) Process', 'title' => 'How we work']) ?>
        <div class="steps">
<?php foreach ($content['steps'] as $i => [$time, $name, $text]): ?>
            <div class="step" style="--step: <?= $i ?>">
                <span class="display accent"><?= two_digits($i + 1) ?></span>
                <div>
                    <p class="label"><?= e($time) ?></p>
                    <h3 class="heading"><?= e($name) ?></h3>
                    <p class="lead"><?= e($text) ?></p>
                </div>
            </div>
<?php endforeach ?>
        </div>
    </div>
</section>

<?php if ($group['plans']): ?>
<section class="section section-follow service-packages" id="packages">
    <div class="container">
<?php partial('section-head', ['label' => '(04) Packages', 'title' => "{$info['name']} packages", 'link' => ['services.php', 'All services & packages ↗']]) ?>
        <div class="plans">
<?php foreach ($group['plans'] as $i => $plan) partial('plan-card', ['plan' => $plan, 'service' => $info['name'], 'i' => $i]) ?>
        </div>
<?php if (!empty($group['note'])): ?>
        <p class="package-note body"><?= e($group['note']) ?></p>
<?php endif ?>
    </div>
</section>
<?php endif ?>

<?php $work = array_filter($content['work'], fn ($key) => isset($projects[$key])) ?>
<?php if ($work): ?>
<section class="section section-follow">
    <div class="container">
<?php partial('section-head', ['label' => '(05) Related work', 'title' => 'Recent projects', 'link' => ['work.php', 'All work ↗']]) ?>
        <div class="project-grid">
<?php foreach ($work as $key): $project = $projects[$key] ?>
            <a class="project-card" href="project.php?slug=<?= $key ?>" data-cursor="" data-reveal style="--reveal-y: 40px">
                <div class="zoom"><?= image($project['cover'], '', '(min-width: 810px) 50vw, 100vw') ?></div>
                <div class="project-card-text">
                    <div>
                        <h3 class="subheading"><?= e($project['title']) ?></h3>
                        <p class="body"><?= e($project['summary']) ?></p>
                    </div>
                    <div>
                        <p class="label accent"><?= e($project['category']) ?></p>
                        <p class="label muted"><?= e($project['year']) ?></p>
                    </div>
                </div>
            </a>
<?php endforeach ?>
        </div>
    </div>
</section>
<?php endif ?>

<section class="section section-follow">
    <div class="container">
<?php partial('section-head', ['label' => '(' . ($work ? '06' : '05') . ') FAQ', 'title' => "Questions about {$info['name']}"]) ?>
<?php partial('accordion', ['items' => $content['faq']]) ?>
    </div>
</section>

<section class="section section-follow">
    <div class="container">
<?php partial('section-head', ['label' => '(' . ($work ? '07' : '06') . ') More services', 'title' => 'Everything else we do', 'link' => ['services.php', 'All services ↗']]) ?>
        <div class="service-rows">
<?php foreach ($list as $s => $other): if ($other['slug'] === $slug) continue ?>
            <a class="row service-row" href="<?= e(service_url($other['slug'])) ?>" data-reveal style="--reveal-y: 20px">
                <p class="label muted">(<?= two_digits($s + 1) ?>)</p>
                <h3 class="subheading"><?= e($other['name']) ?></h3>
                <p class="body"><?= e($other['summary']) ?></p>
                <p class="label"><span class="accent"><?= e(service_price($other['name'])) ?></span> ↗</p>
            </a>
<?php endforeach ?>
        </div>
    </div>
</section>

<section class="section page-cta services-cta">
    <div class="container">
        <p class="label muted">(Next) Let’s talk</p>
        <h2 class="title" data-split><?= split_words($content['cta']['title']) ?></h2>
<?php partial('button', ['href' => 'contact.php', 'label' => $content['cta']['button']]) ?>
    </div>
</section>

<?php
partial('next-link', [
    'href'  => service_url($next['slug']),
    'label' => '(Next service) ↗',
    'title' => $next['name'],
    'size'  => 'display',
]);
require __DIR__ . '/includes/footer.php';
