<?php /** Full-width link to the next entry. Vars: $href, $label, $title, $size ("display" or "title") */ ?>
<a class="next-link" href="<?= e($href) ?>">
    <p class="label"><?= e($label) ?></p>
    <h2 class="<?= $size ?>"><?= e($title) ?></h2>
</a>
