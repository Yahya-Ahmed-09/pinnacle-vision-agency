<?php /** Section heading with a rule below. Vars: $label, optional $title, $link ([href, text]) */ ?>
<div class="section-head">
    <div>
        <p class="label muted"><?= e($label) ?></p>
<?php if (!empty($title)): ?>
        <h2 class="heading" data-split><?= split_words($title) ?></h2>
<?php endif ?>
    </div>
<?php if (!empty($link)): ?>
    <p class="label"><a class="text-link" href="<?= e($link[0]) ?>"><?= e($link[1]) ?></a></p>
<?php endif ?>
</div>
