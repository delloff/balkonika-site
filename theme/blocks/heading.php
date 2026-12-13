<?php $lv = min(4, max(1, (int)($data['level'] ?? 2))); ?>
<div class="shead rv">
  <?php if (!empty($data['kick'])): ?><span class="kick"><?= e($data['kick']) ?></span><?php endif; ?>
  <h<?= $lv ?> class="blk-h"><?= $data['title'] ?? '' ?></h<?= $lv ?>>
</div>