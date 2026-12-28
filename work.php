<?php
require __DIR__ . '/includes/functions.php';

$page    = data('work');
$current = 'work.php';
require __DIR__ . '/includes/header.php';
?>
<section class="section page-intro work-intro">
    <div class="container">
        <p class="label muted"><?= e($page['label']) ?></p>
        <h1 class="display" data-split><?= split_words($page['intro']) ?></h1>
        <div class="work-intro-foot">
            <p class="label work-fields"><?= implode(' · ', array_map(
                fn ($name, $slug) => '<a class="text-link" href="' . e(service_url($slug)) . '">' . e($name) . '</a>',
                array_keys($page['fields']), $page['fields']
            )) ?></p>
            <p class="body"><?= e($page['text']) ?></p>
        </div>
    </div>
</section>

<section class="section projects">
    <div class="container project-grid">
<?php foreach (data('projects') as $slug => $project): ?>
        <a class="project-card" href="project.php?slug=<?= $slug ?>" data-cursor="" data-reveal style="--reveal-y: 40px">
            <div class="zoom"><?= image($project['cover'], '', '(min-width: 810px) 50vw, 100vw') ?></div>
            <div class="project-card-text">
                <div>
                    <h2 class="subheading"><?= e($project['title']) ?></h2>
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
</section>

<section class="section page-cta">
    <div class="container">
        <p class="label muted"><?= e($page['cta']['label']) ?></p>
        <h2 class="title" data-split><?= split_words($page['cta']['title']) ?></h2>
<?php partial('button', ['href' => 'contact.php', 'label' => $page['cta']['button']]) ?>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php' ?>
