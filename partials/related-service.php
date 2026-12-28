<?php
/** Card that links a project or article to its service page. Vars: $slug (service slug), $label (small text above the name) */
$related = find_service($slug ?? '');
if (!$related) {
    return;
}
?>
<section class="section section-follow related-service">
    <div class="container">
        <a class="related-card" href="<?= e(service_url($related['slug'])) ?>" data-cursor="" data-reveal style="--reveal-y: 40px">
            <div class="zoom"><?= image($related['image'], '', '(min-width: 810px) 40vw, 100vw') ?></div>
            <div class="related-text">
                <p class="label muted"><?= e($label ?? '(Related service)') ?></p>
                <h2 class="heading"><?= e($related['name']) ?></h2>
                <p class="lead"><?= e($related['summary']) ?></p>
                <p class="label"><span class="accent"><?= e(service_price($related['name'])) ?></span> — Explore the service ↗</p>
            </div>
        </a>
    </div>
</section>
