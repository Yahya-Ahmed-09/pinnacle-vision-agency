<?php /** Pill button. Vars: $href, $label, $ghost (outlined version) */ ?>
<a class="button<?= !empty($ghost) ? ' button-ghost' : '' ?>" href="<?= e($href) ?>">
    <span><?= e($label) ?></span>
    <span class="button-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 18 13.125 10.875M8.25 6H18v9.75Z"/></svg></span>
</a>
