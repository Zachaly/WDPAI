<?php

declare(strict_types=1);
?>
<article class="facility-card">
    <div class="facility-head">
        <div>
            <span class="facility-location"><?= htmlspecialchars((string) $gymListing['location'], ENT_QUOTES, 'UTF-8') ?></span>
            <h3><?= htmlspecialchars((string) $gymListing['name'], ENT_QUOTES, 'UTF-8') ?></h3>
        </div>
        <span class="tag tag-blue"><?= htmlspecialchars((string) $gymListing['facilityType'], ENT_QUOTES, 'UTF-8') ?></span>
    </div>
    <div class="capacity">
        <div class="capacity-head"><span>FLOOR AREA</span><span><?= htmlspecialchars((string) $gymListing['floorArea'], ENT_QUOTES, 'UTF-8') ?></span></div>
        <div class="capacity-head"><span>MEMBER CAPACITY</span><span><?= htmlspecialchars((string) $gymListing['memberCapacity'], ENT_QUOTES, 'UTF-8') ?></span></div>
    </div>
    <div class="equipment-grid">
        <?php foreach ($gymListing['equipment'] as $equipment): ?>
            <div class="equipment-tile">
                <span class="tile-label"><?= htmlspecialchars((string) $equipment['label'], ENT_QUOTES, 'UTF-8') ?></span>
                <strong><?= htmlspecialchars((string) $equipment['value'], ENT_QUOTES, 'UTF-8') ?></strong>
                <?php if ($equipment['note'] !== ''): ?>
                    <span class="tile-note"><?= htmlspecialchars((string) $equipment['note'], ENT_QUOTES, 'UTF-8') ?></span>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="facility-foot">
        <span class="auditor"><svg class="icon icon-lime"><use href="#i-check"></use></svg>COMMUNITY SUBMISSION</span>
        <a class="mini-button" href="#reviews">View details</a>
    </div>
</article>
