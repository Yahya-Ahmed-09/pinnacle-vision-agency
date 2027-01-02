<?php /** One package card. Vars: $plan (time, name, price, text, best, plus, list, featured), $service (service name, for the quote link), $i (position, for the reveal delay) */ ?>
<div class="plan<?= !empty($plan['featured']) ? ' plan-featured' : '' ?>" data-reveal style="--reveal-y: 30px; --reveal-delay: <?= ($i ?? 0) * 80 ?>ms">
    <div class="plan-top">
        <p class="label"><?= e($plan['time']) ?></p>
        <h3 class="heading"><?= e($plan['name']) ?></h3>
        <p class="body"><?= e($plan['text']) ?></p>
        <p class="plan-best"><span class="label">Best for</span> <?= e($plan['best']) ?></p>
    </div>
    <div class="plan-bottom">
        <p class="subheading"><?= e($plan['price']) ?></p>
<?php if (!empty($plan['plus'])): ?>
        <p class="plan-plus"><?= e($plan['plus']) ?></p>
<?php endif ?>
        <ul class="plan-list">
<?php foreach ($plan['list'] as $line): ?>
            <li class="body"><span aria-hidden="true">✳</span><?= e($line) ?></li>
<?php endforeach ?>
        </ul>
<?php partial('button', [
    'href'  => 'contact.php?' . http_build_query(['service' => $service ?? '', 'package' => $plan['name']]) . '#form',
    'label' => 'Get a quote',
]) ?>
    </div>
</div>
