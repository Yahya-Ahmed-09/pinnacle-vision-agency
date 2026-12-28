<?php
/**
 * "Services" in the main menu with its mega menu: opens on hover, on focus and with the arrow button (initMegaMenu in main.js).
 * Vars: $label (menu text), $number ("03"), $active (true on the Services pages). Texts in data/services.php ("menu").
 */
$menu = data('services')['menu'];
?>
        <div class="nav-mega" data-mega>
            <a href="services.php"<?= $active ? ' aria-current="page"' : '' ?>><span><?= e($label) ?></span><small><?= $number ?></small></a>
            <button class="mega-toggle" type="button" aria-expanded="false" aria-controls="mega-services" aria-label="Show all services">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </button>
            <div class="mega" id="mega-services">
                <div class="mega-inner">
                    <div class="mega-intro">
                        <p class="label muted"><?= e($menu['label']) ?></p>
                        <p class="mega-title"><?= e($menu['title']) ?></p>
                        <p class="body"><?= e($menu['text']) ?></p>
<?php partial('button', ['href' => 'services.php', 'label' => $menu['button']]) ?>
                    </div>
                    <ul class="mega-list">
<?php foreach (data('service-list') as $index => $service): ?>
                        <li style="--i: <?= $index ?>">
                            <a class="mega-card" href="<?= e(service_url($service['slug'])) ?>">
                                <span class="mega-thumb"><?= image($service['image'], '', '240px') ?></span>
                                <span class="mega-text">
                                    <span class="micro muted"><?= two_digits($index + 1) ?></span>
                                    <span class="mega-name"><?= e($service['name']) ?></span>
                                    <span class="mega-summary"><?= e($service['summary']) ?></span>
                                    <span class="micro accent"><?= e(service_price($service['name'])) ?></span>
                                </span>
                                <span class="mega-arrow" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M7 17 17 7M8 7h9v9"/></svg></span>
                            </a>
                        </li>
<?php endforeach ?>
                        <li class="mega-cta-item" style="--i: <?= count(data('service-list')) ?>">
                            <a class="mega-cta" href="contact.php">
                                <span class="micro"><?= e($menu['cta'][0]) ?></span>
                                <span class="mega-name"><?= e($menu['cta'][1]) ?></span>
                                <span class="mega-arrow" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M7 17 17 7M8 7h9v9"/></svg></span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
