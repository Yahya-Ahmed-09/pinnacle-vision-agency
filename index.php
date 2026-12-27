<?php
require __DIR__ . '/includes/functions.php';

$page = data('home');
require __DIR__ . '/includes/header.php';

$hero = $page['hero'];

// The giant title: all words but the last on the left, the last one on the right.
if (!$hero['lines']) {
    $words = explode(' ', site('name'));
    $lastWord = count($words) > 1 ? array_pop($words) : '';
    $hero['lines'] = [implode(' ', $words), $lastWord . '©'];
}

// Long names need smaller letters to fit: 8 letters is full size.
$heroScale = min(1, 8 / max(array_map('mb_strlen', $hero['lines'])));

// The four small texts in the hero are drawn twice: dark, and light on top of the photo.
$heroNotes = function () use ($hero) { ?>
            <p class="hero-note micro"><?= e($hero['top_left']) ?></p>
            <p class="hero-note micro"><?= e(site('city')) ?> <span data-clock="<?= e(site('time_zone')) ?>"></span></p>
            <p class="hero-note micro"><?= e($hero['bottom_left']) ?></p>
            <p class="hero-note micro"><?= e($hero['bottom_right']) ?></p>
<?php };
?>
<section class="hero" data-hero style="--hero-scale: <?= round($heroScale, 3) ?>" aria-label="<?= e(site('name')) ?>">
    <div class="hero-sticky">
        <div class="hero-notes">
<?php $heroNotes() ?>
        </div>
        <div class="hero-title">
            <h1><span><?= e($hero['lines'][0]) ?></span> <span><?= e($hero['lines'][1]) ?></span></h1>
        </div>
        <div class="hero-window" aria-hidden="true">
            <div class="hero-photo"><?= image($hero['image'], '', '100vw', false) ?></div>
            <div class="hero-title">
                <div><span><?= e($hero['lines'][0]) ?></span> <span><?= e($hero['lines'][1]) ?></span></div>
            </div>
            <div class="hero-notes">
<?php $heroNotes() ?>
            </div>
        </div>
    </div>
</section>

<section class="section manifesto">
    <div class="container manifesto-grid">
        <div class="manifesto-side">
            <?php foreach ($page['manifesto']['labels'] as $label): ?>
            <p class="label muted"><?= e($label) ?></p>
<?php endforeach ?>
        </div>
        <div class="manifesto-main">
            <h2 class="heading" data-split><?= split_words($page['manifesto']['text']) ?>
                <span class="muted"><?= split_words($page['manifesto']['muted']) ?></span></h2>
            <div class="button-row">
<?php foreach ($page['manifesto']['buttons'] as $label => $href) partial('button', ['href' => $href, 'label' => $label, 'ghost' => true]) ?>
            </div>
        </div>
    </div>
</section>

<section class="section section-follow">
    <div class="container">
<?php
$page['work']['link'][1] = str_replace('{count}', two_digits(count(data('projects'))), $page['work']['link'][1]);
partial('section-head', $page['work']);
?>
        <div class="work-row" data-work-row>
<?php $i = 0; foreach (data('projects') as $slug => $project): $number = two_digits(++$i); ?>
            <a class="work-panel<?= $i === 1 ? ' is-active' : '' ?>" href="project.php?slug=<?= $slug ?>" data-cursor="View" aria-label="<?= e("{$project['title']} — {$project['category']}, {$project['year']}") ?>">
                <div class="work-panel-image"><?= image($project['cover'], '', '(min-width: 810px) 60vw, 78vw') ?></div>
                <span class="work-panel-side micro"><?= $number ?> — <?= e($project['title']) ?></span>
                <div class="work-panel-info">
                    <span class="work-panel-category micro"><i>(<?= $number ?>) </i><?= e($project['category']) ?></span>
                    <span class="work-panel-title"><?= e($project['title']) ?></span>
                    <span class="work-panel-year micro"><?= e($project['year']) ?></span>
                </div>
            </a>
<?php endforeach ?>
        </div>
    </div>
</section>

<section class="section capabilities">
    <div class="container">
<?php partial('section-head', $page['capabilities']) ?>
<?php partial('service-wheel') ?>
    </div>
</section>

<div class="marquee" data-marquee aria-label="<?= e(implode(', ', $page['clients'])) ?>">
    <div class="marquee-track">
<?php for ($copy = 0; $copy < 3; $copy++): ?>
        <div class="marquee-group"<?= $copy ? ' aria-hidden="true"' : '' ?>>
<?php foreach ($page['clients'] as $client): ?>
            <span><?= e($client) ?></span><span class="accent" aria-hidden="true">✳</span>
<?php endforeach ?>
        </div>
<?php endfor ?>
    </div>
</div>

<section class="section numbers">
    <div class="container">
<?php partial('section-head', $page['numbers_head']) ?>
        <div class="stats">
<?php $i = 0; foreach ($page['numbers'] as [$number, $label]): ?>
            <div class="stat" data-reveal style="--reveal-y: 30px; --reveal-delay: <?= $i * 80 ?>ms">
                <p class="label muted">(<?= two_digits(++$i) ?>)</p>
                <div>
                    <h3 class="title"><?= e($number) ?></h3>
                    <p class="body"><?= e($label) ?></p>
                </div>
            </div>
<?php endforeach ?>
        </div>
    </div>
</section>

<section class="section section-follow">
    <div class="container">
<?php partial('image-trail', $page['playground']) ?>
    </div>
</section>

<section class="section section-follow">
    <div class="container">
<?php partial('section-head', $page['journal']) ?>
        <div class="journal-cards">
<?php foreach (array_slice(data('articles'), 0, 3) as $slug => $article): ?>
            <a class="journal-card" href="article.php?slug=<?= $slug ?>" data-cursor="">
                <div class="zoom"><?= image($article['cover'], '', '(min-width: 1200px) 33vw, (min-width: 810px) 50vw, 100vw') ?></div>
                <div class="journal-card-meta">
                    <p class="label accent"><?= e($article['category']) ?></p>
                    <time datetime="<?= $article['date'] ?>"><?= date('M j, Y', strtotime($article['date'])) ?></time>
                </div>
                <h3 class="subheading"><?= e($article['title']) ?></h3>
                <p class="body"><?= e($article['summary']) ?></p>
            </a>
<?php endforeach ?>
        </div>
    </div>
</section>

<section class="section home-cta">
    <div class="container">
        <p class="label muted"><?= e($page['cta']['label']) ?></p>
        <h2 class="display" data-split="letters" aria-label="<?= e($page['cta']['title']) ?>"><?= split_letters($page['cta']['title']) ?></h2>
        <div class="home-cta-actions">
<?php partial('button', ['href' => 'contact.php', 'label' => $page['cta']['button']]) ?>
<?php partial('scramble-email') ?>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php' ?>
