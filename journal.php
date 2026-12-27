<?php
require __DIR__ . '/includes/functions.php';

$page    = data('journal');
$current = 'journal.php';
require __DIR__ . '/includes/header.php';

$articles     = data('articles');
$featuredSlug = array_key_first($articles);
$featured     = $articles[$featuredSlug];
$formatDate   = fn (string $date) => date('M j, Y', strtotime($date));
?>
<section class="section page-intro">
    <div class="container">
        <p class="label muted"><?= e($page['label']) ?></p>
        <h1 class="display" data-split><?= split_words($page['intro']) ?></h1>
    </div>
</section>

<section class="section journal-featured">
    <div class="container">
        <a class="featured-card" href="article.php?slug=<?= $featuredSlug ?>" data-cursor="">
            <div class="zoom"><?= image($featured['cover'], '', '(min-width: 1200px) 58vw, 100vw', false) ?></div>
            <div class="featured-text">
                <div class="featured-meta">
                    <p class="label accent">Featured</p>
                    <p class="label muted"><?= e($featured['category']) ?></p>
                    <time datetime="<?= $featured['date'] ?>"><?= $formatDate($featured['date']) ?></time>
                </div>
                <h2 class="heading"><?= e($featured['title']) ?></h2>
                <p class="lead"><?= e($featured['summary']) ?></p>
                <p class="label">Read article ↗</p>
            </div>
        </a>
    </div>
</section>

<section class="section journal-archive">
    <div class="container">
<?php partial('section-head', $page['archive']) ?>
        <div>
<?php foreach (array_slice($articles, 1) as $slug => $article): ?>
            <a class="row archive-row" href="article.php?slug=<?= $slug ?>">
                <time datetime="<?= $article['date'] ?>"><?= $formatDate($article['date']) ?></time>
                <h3 class="subheading"><?= e($article['title']) ?></h3>
                <p class="label accent"><?= e($article['category']) ?></p>
            </a>
<?php endforeach ?>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php' ?>
