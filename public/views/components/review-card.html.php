<?php

declare(strict_types=1);
?>
<article class="review-card">
    <div class="review-media">
        <div class="media-top">
            <span class="media-badge">COMMUNITY SUBMISSION</span>
            <span class="tag tag-blue"><?= htmlspecialchars((string) $gymListing['facilityType'], ENT_QUOTES, 'UTF-8') ?></span>
        </div>
        <div class="media-caption">
            <span class="eyebrow-text text-lime"><?= htmlspecialchars((string) $gymListing['location'], ENT_QUOTES, 'UTF-8') ?></span>
            <h3><?= htmlspecialchars((string) $gymListing['name'], ENT_QUOTES, 'UTF-8') ?></h3>
        </div>
    </div>
    <div class="review-body">
        <p class="listing-description"><?= htmlspecialchars((string) $gymListing['description'], ENT_QUOTES, 'UTF-8') ?></p>
        <dl class="spec-list">
            <div>
                <dt>Facility type</dt>
                <dd><strong><?= htmlspecialchars((string) $gymListing['facilityType'], ENT_QUOTES, 'UTF-8') ?></strong></dd>
            </div>
            <div>
                <dt>Floor area</dt>
                <dd><?= htmlspecialchars((string) $gymListing['floorArea'], ENT_QUOTES, 'UTF-8') ?></dd>
            </div>
            <div>
                <dt>Member capacity</dt>
                <dd><?= htmlspecialchars((string) $gymListing['memberCapacity'], ENT_QUOTES, 'UTF-8') ?></dd>
            </div>
            <div>
                <dt>Equipment</dt>
                <dd><?= htmlspecialchars((string) $gymListing['equipmentSummary'], ENT_QUOTES, 'UTF-8') ?></dd>
            </div>
        </dl>
        <div class="review-meta">
            <span class="muted">Details from gym submission</span>
            <a class="text-link" href="#inventory">View inventory <svg class="icon"><use href="#i-arrow-right"></use></svg></a>
        </div>
    </div>
</article>
