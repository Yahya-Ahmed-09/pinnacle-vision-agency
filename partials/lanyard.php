<?php /** Draggable ID badge (initLanyards in main.js). Vars: $member, $index, $pass (texts) */
$dark = $index % 2 === 1;
$bars = [[0, 1], [5.2, 3], [12.4, 2], [16.6, 1], [19.8, 1], [23, 3], [30.2, 3], [36.4, 1], [41.6, 1], [44.8, 1], [48, 2], [52.2, 3], [57.4, 3], [62.6, 2], [68.8, 1], [73, 3], [78.2, 3]];
?>
<div class="lanyard<?= $dark ? ' lanyard-dark' : '' ?>" data-lanyard data-length="<?= $dark ? 240 : 180 ?>">
    <svg class="lanyard-strap" aria-hidden="true">
        <path class="strap-shadow"/>
        <path class="strap" id="strap-<?= $index ?>"/>
        <text dy="3.5"><textPath href="#strap-<?= $index ?>" startOffset="2%"><?= implode('  ✳  ', array_fill(0, 6, e(site('name')))) ?></textPath></text>
    </svg>
    <div class="badge" role="button" tabindex="0" data-cursor="Drag" aria-label="<?= e("{$member['name']}, {$member['role']}. Credential — drag to throw, press Enter to flip.") ?>">
        <div class="badge-flip">
            <div class="badge-sleeve"></div>
            <div class="badge-face badge-front">
                <?= image($member['cover'], '', '420px', true, 'badge-cover') ?>

                <div class="badge-shade"></div>
                <div class="badge-slot"></div>
                <div class="badge-content">
                    <div class="badge-row badge-top">
                        <span><?= e($pass['title']) ?></span>
                        <span class="badge-pass"><?= e($pass['badge']) ?></span>
                    </div>
                    <div class="badge-info">
                        <div class="badge-portrait"><?= image($member['photo'], $member['name'], '160px') ?></div>
                        <strong><?= e($member['name']) ?></strong>
                        <div class="badge-row"><span><?= e($member['role']) ?></span><span>ID-<?= str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT) ?></span></div>
                        <svg class="badge-barcode" viewBox="0 0 120 22" preserveAspectRatio="none" aria-hidden="true">
<?php foreach ($bars as [$x, $width]): ?>
                            <rect x="<?= $x ?>" width="<?= $width ?>" height="22"/>
<?php endforeach ?>
                        </svg>
                    </div>
                </div>
                <div class="badge-shine"></div>
            </div>
            <div class="badge-face badge-back">
                <div class="badge-slot"></div>
                <strong><?= e($pass['back_title']) ?></strong>
                <span><?= e($pass['back_text']) ?></span>
            </div>
            <div class="badge-clip"></div>
        </div>
    </div>
</div>
