<?php
require __DIR__ . '/includes/functions.php';

$page    = data('services');
$current = 'services.php';
require __DIR__ . '/includes/header.php';

$details = array_map(
    fn ($service) => [
        'title' => $service['name'], 'text' => $service['text'], 'tags' => $service['details'],
        'link'  => [service_url($service['slug']), "Explore {$service['name']} ↗"],
    ],
    data('service-list')
);
$serviceSlugs = array_column(data('service-list'), 'slug', 'name');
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
        <div class="packages" data-packages>
            <div class="package-tabs" role="tablist" aria-label="Packages by service">
<?php foreach ($page['packages'] as $t => $group): ?>
                <button class="package-tab micro" type="button" role="tab" id="package-tab-<?= $t ?>" aria-controls="package-panel-<?= $t ?>" aria-selected="<?= $t === 0 ? 'true' : 'false' ?>"<?= $t === 0 ? '' : ' tabindex="-1"' ?>><?= e($group['service']) ?></button>
<?php endforeach ?>
            </div>
<?php foreach ($page['packages'] as $t => $group): ?>
            <div class="package-panel<?= $t === 0 ? ' is-active' : '' ?>" role="tabpanel" id="package-panel-<?= $t ?>" aria-labelledby="package-tab-<?= $t ?>">
                <p class="package-panel-title label muted">(<?= two_digits($t + 1) ?>) <?= e($group['service']) ?></p>
                <div class="plans">
<?php foreach ($group['plans'] as $i => $plan) partial('plan-card', ['plan' => $plan, 'service' => $group['service'], 'i' => $i]) ?>
                </div>
<?php if (!empty($group['note'])): ?>
                <p class="package-note body"><?= e($group['note']) ?></p>
<?php endif ?>
<?php if (isset($serviceSlugs[$group['service']])): ?>
                <p class="package-link label"><a class="text-link" href="<?= e(service_url($serviceSlugs[$group['service']])) ?>">Full <?= e($group['service']) ?> details ↗</a></p>
<?php endif ?>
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
