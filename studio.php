<?php
require __DIR__ . '/includes/functions.php';

$page    = data('studio');
$current = 'studio.php';
require __DIR__ . '/includes/header.php';
?>
<section class="section studio-intro">
    <div class="container">
        <p class="label muted"><?= e($page['label']) ?></p>
        <h1 class="display" data-split><?= split_words($page['intro']) ?></h1>
        <div class="studio-about">
            <p class="label muted"><?= e($page['about']['label']) ?></p>
            <p class="lead"><?= e($page['about']['lead']) ?></p>
            <p class="body"><?= e($page['about']['text']) ?></p>
        </div>
    </div>
</section>

<div class="cover studio-cover" data-reveal="scale"><?= image($page['image']) ?></div>

<section class="section studio-values">
    <div class="container">
<?php partial('section-head', $page['values_head']) ?>
        <div>
<?php $i = 0; foreach ($page['values'] as [$name, $text]): ?>
            <div class="value" data-reveal style="--reveal-y: 20px">
                <p class="label muted">(<?= two_digits(++$i) ?>)</p>
                <h3 class="subheading"><?= e($name) ?></h3>
                <p class="body"><?= e($text) ?></p>
            </div>
<?php endforeach ?>
        </div>
    </div>
</section>

<section class="section section-follow studio-team">
    <div class="container">
<?php partial('section-head', $page['team_head']) ?>
        <div class="lanyards">
<?php foreach ($page['team'] as $index => $member) partial('lanyard', ['member' => $member, 'index' => $index, 'pass' => $page['pass']]) ?>
        </div>
        <p class="label muted"><?= e($page['team_tip']) ?></p>
    </div>
</section>

<section class="section section-follow">
    <div class="container">
<?php partial('section-head', $page['awards_head']) ?>
        <div>
<?php foreach ($page['awards'] as [$award, $prize, $project, $year]): ?>
            <div class="row award-row">
                <p class="lead"><?= e($award) ?></p>
                <p class="body"><?= e($prize) ?></p>
                <p class="body"><?= e($project) ?></p>
                <p class="label"><?= e($year) ?></p>
            </div>
<?php endforeach ?>
        </div>
    </div>
</section>

<section class="section studio-culture">
    <div class="container">
<?php partial('image-trail', $page['culture']) ?>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php' ?>
