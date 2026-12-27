<?php
/** One case study: project.php?slug=soft-machines (content in data/projects.php) */
require __DIR__ . '/includes/functions.php';

$projects = data('projects');
$slug     = is_string($_GET['slug'] ?? null) ? $_GET['slug'] : '';
$project  = $projects[$slug] ?? not_found();
$nextSlug = next_entry($projects, $slug);

$page    = ['title' => $project['title'] . ' — ' . site('name'), 'description' => $project['summary']];
$current = 'work.php';
require __DIR__ . '/includes/header.php';
?>
<section class="section case-intro">
    <div class="container">
        <div class="case-tags">
            <p class="label muted">(Case Study)</p>
            <p class="label accent"><?= e($project['category']) ?></p>
        </div>
        <h1 class="display" data-reveal style="--reveal-y: 50px"><?= e($project['title']) ?></h1>
        <div class="case-summary">
            <p class="lead"><?= e($project['summary']) ?></p>
            <dl class="case-meta">
<?php foreach (['client', 'year', 'role', 'services'] as $field): ?>
                <div>
                    <dt class="label muted"><?= ucfirst($field) ?></dt>
                    <dd class="body"><?= e($project[$field]) ?></dd>
                </div>
<?php endforeach ?>
            </dl>
        </div>
    </div>
</section>

<div class="cover case-cover" data-parallax><?= image($project['cover'], $project['title'], '100vw', false) ?></div>

<section class="section case-story">
    <div class="container case-story-grid">
        <div class="case-story-side">
            <p class="label muted">(01) Overview</p>
            <p class="label muted">Scroll to read ↓</p>
        </div>
        <div class="rich-text">
<?php foreach ($project['body'] as [$tag, $text]): ?>
            <<?= $tag ?>><?= e($text) ?></<?= $tag ?>>
<?php endforeach ?>
        </div>
    </div>
</section>

<section class="section case-block">
    <div class="container case-gallery">
<?php foreach ($project['gallery'] as $name): ?>
        <div data-reveal style="--reveal-y: 40px"><?= image($name, '', '(min-width: 810px) 50vw, 100vw') ?></div>
<?php endforeach ?>
    </div>
</section>

<section class="section case-block">
    <div class="container">
<?php partial('section-head', ['label' => '(02) Results']) ?>
        <div class="case-results">
<?php foreach ($project['results'] as $value => $label): ?>
            <div data-reveal style="--reveal-y: 30px">
                <h2 class="display accent"><?= e((string) $value) ?></h2>
                <p class="lead"><?= e($label) ?></p>
            </div>
<?php endforeach ?>
        </div>
    </div>
</section>

<?php
partial('next-link', [
    'href'  => "project.php?slug=$nextSlug",
    'label' => '(Next project) ↗',
    'title' => $projects[$nextSlug]['title'],
    'size'  => 'display',
]);
require __DIR__ . '/includes/footer.php';
