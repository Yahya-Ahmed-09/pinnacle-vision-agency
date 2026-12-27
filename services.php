<?php
require __DIR__ . '/includes/functions.php';

$page    = data('services');
$current = 'services.php';
require __DIR__ . '/includes/header.php';

$details = array_map(
    fn ($service) => ['title' => $service['name'], 'text' => $service['text'], 'tags' => $service['details']],
    data('service-list')
);
?>
<section class="section page-intro">
    <div class="container">
        <p class="label muted"><?= e($page['label']) ?></p>
        <h1 class="display" data-split><?= split_words($page['intro']) ?></h1>
    </div>
</section>

<section class="section services-wheel">
    <div class="container">
<?php partial('service-wheel') ?>
    </div>
</section>

<section class="section section-follow">
    <div class="container">
<?php partial('section-head', $page['details_head']) ?>
<?php partial('accordion', ['items' => $details, 'open' => 0]) ?>
    </div>
</section>

<section class="section section-follow services-process">
    <div class="container">
<?php partial('section-head', $page['steps_head']) ?>
        <div class="steps">
<?php foreach ($page['steps'] as $i => [$time, $name, $text]): ?>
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

<section class="section section-follow">
    <div class="container">
<?php partial('section-head', $page['plans_head']) ?>
        <div class="plans">
<?php foreach ($page['plans'] as $i => $plan): ?>
            <div class="plan<?= !empty($plan['featured']) ? ' plan-featured' : '' ?>" data-reveal style="--reveal-y: 30px; --reveal-delay: <?= $i * 80 ?>ms">
                <div class="plan-top">
                    <p class="label"><?= e($plan['time']) ?></p>
                    <h3 class="heading"><?= e($plan['name']) ?></h3>
                    <p class="body"><?= e($plan['text']) ?></p>
                </div>
                <div class="plan-bottom">
<?php foreach ($plan['list'] as $line): ?>
                    <p class="body">✳ <?= e($line) ?></p>
<?php endforeach ?>
                    <p class="subheading"><?= e($plan['price']) ?></p>
                </div>
            </div>
<?php endforeach ?>
        </div>
    </div>
</section>

<section class="section section-follow">
    <div class="container">
<?php partial('section-head', $page['faq_head']) ?>
<?php partial('accordion', ['items' => $page['faq']]) ?>
    </div>
</section>

<section class="section page-cta services-cta">
    <div class="container">
        <p class="label muted"><?= e($page['cta']['label']) ?></p>
        <h2 class="title" data-split><?= split_words($page['cta']['title']) ?></h2>
<?php partial('button', ['href' => 'contact.php', 'label' => $page['cta']['button']]) ?>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php' ?>
