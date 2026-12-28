<?php /** 3D wheel of services with a preview. Turns with scroll, drag, click and arrow keys (initWheel in main.js). */
$services = data('service-list');
$total = two_digits(count($services));

// Length of the longest service name: the CSS makes the letters smaller when it would not fit.
$wheelChars = max(array_map(fn ($service) => mb_strlen($service['name']), $services));
?>
<div class="wheel" data-wheel style="--wheel-chars: <?= $wheelChars ?>">
    <div class="wheel-sticky">
        <div class="wheel-list" role="listbox" aria-label="Services" tabindex="0" data-cursor="Drag">
            <div class="wheel-drum">
<?php foreach ($services as $i => $service): ?>
                <div class="wheel-item" id="wheel-item-<?= $i ?>" role="option" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>">
                    <span><?= e($service['name']) ?></span><small><?= two_digits($i + 1) ?></small>
                </div>
<?php endforeach ?>
            </div>
            <span class="wheel-count micro">(<b data-wheel-current>01</b>/<?= $total ?>)</span>
        </div>
        <div class="wheel-previews">
<?php foreach ($services as $i => $service): ?>
            <div class="wheel-preview<?= $i === 0 ? ' is-active' : '' ?>">
                <div class="wheel-image">
                    <?= image($service['image'], $service['name'], '(min-width: 810px) 36vw, 100vw') ?>

                    <span class="micro">(<?= two_digits($i + 1) ?>/<?= $total ?>)</span>
                </div>
                <p><?= e($service['summary']) ?></p>
                <ul class="tags">
<?php foreach ($service['tags'] as $tag): ?>
                    <li class="micro"><?= e($tag) ?></li>
<?php endforeach ?>
                </ul>
<?php if (!empty($service['slug'])): ?>
                <a class="label text-link wheel-link" href="<?= e(service_url($service['slug'])) ?>">Explore <?= e($service['name']) ?> ↗</a>
<?php endif ?>
            </div>
<?php endforeach ?>
        </div>
    </div>
</div>
