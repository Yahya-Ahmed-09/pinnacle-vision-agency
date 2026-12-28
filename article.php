<?php
/** One journal article: article.php?slug=motion-is-a-brand-asset (content in data/articles.php) */
require __DIR__ . '/includes/functions.php';

$articles = data('articles');
$slug     = is_string($_GET['slug'] ?? null) ? $_GET['slug'] : '';
$article  = $articles[$slug] ?? not_found();
$nextSlug = next_entry($articles, $slug);

$page    = ['title' => $article['title'] . ' — ' . site('name') . ' Journal', 'description' => $article['summary']];
$current = 'journal.php';
require __DIR__ . '/includes/header.php';
?>
<section class="section article-intro">
    <div class="container">
        <div class="article-meta">
            <p class="label"><a class="text-link" href="journal.php">← Journal</a></p>
<?php if (!empty($article['service'])): ?>
            <p class="label"><a class="text-link accent" href="<?= e(service_url($article['service'])) ?>"><?= e($article['category']) ?> ↗</a></p>
<?php else: ?>
            <p class="label accent"><?= e($article['category']) ?></p>
<?php endif ?>
            <time datetime="<?= $article['date'] ?>"><?= date('M j, Y', strtotime($article['date'])) ?></time>
            <p class="label muted"><?= e($article['read']) ?></p>
        </div>
        <h1 class="title" data-reveal style="--reveal-y: 40px"><?= e($article['title']) ?></h1>
        <p class="lead muted"><?= e($article['summary']) ?></p>
    </div>
</section>

<div class="cover article-cover" data-reveal="scale"><?= image($article['cover'], $article['title'], '100vw', false) ?></div>

<section class="section article-body">
    <div class="container">
        <div class="rich-text">
<?php foreach ($article['body'] as [$tag, $text]): ?>
            <<?= $tag ?>><?= e($text) ?></<?= $tag ?>>
<?php endforeach ?>
        </div>
        <div class="article-foot">
            <p class="label muted"><?= e(data('journal')['author']) ?></p>
            <p class="label"><a class="text-link" href="journal.php">All articles ↗</a></p>
        </div>
    </div>
</section>

<?php
partial('related-service', ['slug' => $article['service'] ?? '', 'label' => '(Need help with this?)']);
partial('next-link', [
    'href'  => "article.php?slug=$nextSlug",
    'label' => '(Next article) ↗',
    'title' => $articles[$nextSlug]['title'],
    'size'  => 'title',
]);
require __DIR__ . '/includes/footer.php';
