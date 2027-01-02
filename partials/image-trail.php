<?php /** Images follow the cursor (initImageTrail in main.js). Vars: $label, $text */
$images = data('home')['trail_images'];
?>
<div class="image-trail" data-trail='<?= json_encode(array_map(fn ($name) => "assets/images/$name-512.webp", $images), JSON_UNESCAPED_SLASHES) ?>'>
    <div class="image-trail-text">
        <span class="micro muted"><?= e($label) ?></span>
        <p><?= e($text) ?></p>
    </div>
</div>
