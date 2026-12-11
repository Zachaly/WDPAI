<?php

declare(strict_types=1);
?>
<li><b>#<?= htmlspecialchars((string) $sanctuary['rank'], ENT_QUOTES, 'UTF-8') ?></b><span><strong><?= htmlspecialchars((string) $sanctuary['name'], ENT_QUOTES, 'UTF-8') ?></strong><small><?= htmlspecialchars((string) $sanctuary['details'], ENT_QUOTES, 'UTF-8') ?></small><small><?= htmlspecialchars((string) $sanctuary['facilityType'], ENT_QUOTES, 'UTF-8') ?> &bull; <?= htmlspecialchars((string) $sanctuary['equipment'], ENT_QUOTES, 'UTF-8') ?></small></span><span class="sanctuary-score"><strong>SUBMITTED</strong><small>DIRECTORY</small></span></li>
