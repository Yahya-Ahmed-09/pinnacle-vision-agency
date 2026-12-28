<?php /** Expandable rows. Vars: $items (title, text, tags, optional link [href, text]), $open (index open at start, or null) */ ?>
<div class="accordion">
<?php foreach ($items as $i => $item): ?>
    <details<?= $i === ($open ?? null) ? ' open' : '' ?>>
        <summary>
            <span class="label muted">(<?= two_digits($i + 1) ?>)</span>
            <h3 class="subheading"><?= e($item['title']) ?></h3>
            <span class="accordion-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3.75 12h16.5M12 3.75v16.5"/></svg></span>
        </summary>
        <div class="accordion-body">
            <p class="lead"><?= e($item['text']) ?></p>
            <p class="label accent"><?= e($item['tags']) ?></p>
<?php if (!empty($item['link'])): ?>
            <p class="label"><a class="text-link" href="<?= e($item['link'][0]) ?>"><?= e($item['link'][1]) ?></a></p>
<?php endif ?>
        </div>
    </details>
<?php endforeach ?>
</div>
