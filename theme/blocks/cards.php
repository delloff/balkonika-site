<div class="seo-cols seo-cols-3">
  <?php foreach (($data['cards'] ?? []) as $i => $c): ?>
  <div class="seo-col rv"<?= $i ? ' style="--d:.' . $i . 's"' : '' ?>>
    <?php if (!empty($c['image'])): ?>
    <div class="fc-photo"><img src="<?= UPLOADS_URL ?>/blocks/<?= e($c['image']) ?>" alt="<?= e($c['title'] ?? '') ?>" loading="lazy" decoding="async"></div>
    <?php endif; ?>
    <h3 class="seo-h"><?= e($c['title'] ?? '') ?></h3>
    <p><?= e($c['body'] ?? '') ?></p>
  </div>
  <?php endforeach; ?>
</div>