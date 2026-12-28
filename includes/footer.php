<?php
$footer = data('footer');
$phoneLink = 'tel:' . preg_replace('/[^+\d]/', '', site('phone'));
?>
</main>

<footer class="site-footer">
    <div class="footer-top">
        <p class="footer-pitch"><?= e($footer['pitch']) ?></p>
        <p class="footer-email"><a href="mailto:<?= e(site('email')) ?>"><?= e(site('email')) ?> ↗</a></p>
    </div>

    <div class="footer-columns">
        <div>
            <p class="label muted">(<?= e($footer['columns']['studio']) ?>)</p>
<?php foreach (site('address') as $line): ?>
            <p><?= e($line) ?></p>
<?php endforeach ?>
            <p><a href="<?= $phoneLink ?>"><?= e(site('phone')) ?></a></p>
        </div>
        <div>
            <p class="label muted">(<?= e($footer['columns']['services']) ?>)</p>
<?php foreach (data('service-list') as $item): ?>
            <p><a href="<?= e(service_url($item['slug'])) ?>"><?= e($item['name']) ?></a></p>
<?php endforeach ?>
        </div>
        <div>
            <p class="label muted">(<?= e($footer['columns']['sitemap']) ?>)</p>
<?php foreach (site('nav') as $href => $label): ?>
            <p><a href="<?= $href ?>"><?= e($label) ?></a></p>
<?php endforeach ?>
        </div>
        <div>
            <p class="label muted">(<?= e($footer['columns']['social']) ?>)</p>
<?php foreach (site('social') as $label => $href): ?>
            <p><a href="<?= e($href) ?>" target="_blank" rel="noopener"><?= e($label) ?></a></p>
<?php endforeach ?>
        </div>
        <div>
            <p class="label muted">(<?= e($footer['columns']['newsletter']) ?>)</p>
            <p><?= e($footer['newsletter']) ?></p>
            <p><a href="contact.php"><?= e($footer['newsletter_link']) ?></a></p>
        </div>
    </div>

    <svg class="footer-wordmark" viewBox="0 0 109.96 16" role="img" aria-label="<?= e(site('name')) ?>" data-reveal style="--reveal-y: 80px">
        <text x="0" y="13.4"><?= e(site('name')) ?></text>
    </svg>

    <div class="footer-bottom">
        <p class="label muted">© <?= date('Y') ?> <?= e(site('name')) ?>. <?= e($footer['rights']) ?></p>
        <p class="label"><a href="https://noel.marketing/framer-themes/" target="_blank" rel="noopener">Template created by Noel Dario Andres</a></p>
        <p class="label"><?= e(site('location_line')) ?></p>
    </div>
</footer>
</body>
</html>
