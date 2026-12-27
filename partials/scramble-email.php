<?php /** E-mail link whose letters scramble on load and hover. Vars: optional $accent */ ?>
<p class="scramble<?= !empty($accent) ? ' accent' : '' ?>">
    <a href="mailto:<?= e(site('email')) ?>" aria-label="<?= e(site('email')) ?>" data-scramble><?= e(site('email')) ?></a>
</p>
