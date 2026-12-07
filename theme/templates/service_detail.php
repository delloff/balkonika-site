<?php $pf = get_price_from($service['title']); ?>
<section class="page">
  <div class="wrap">
    <div class="breadcrumbs">
      <a href="/uslugi/">Услуги</a> /
      <a href="/<?= e($category['slug']) ?>/"><?= e($category['name']) ?></a> /
      <?= e($service['title']) ?>
    </div>
    <h1><?= e($service['title']) ?><?php if ($pf): ?> <span class="price-badge"><?= e($pf) ?></span><?php endif; ?></h1>
    <p class="sub"><?= e($service['short']) ?></p>
    <?php if ($service['image']): ?>
    <div style="max-width:780px;margin-top:26px">
      <img src="<?= UPLOADS_URL ?>/services/<?= e($service['image']) ?>" alt="<?= e($service['title']) ?>"
           style="width:100%;border:2px solid var(--ink);border-radius:14px;box-shadow:var(--hs)">
    </div>
    <?php endif; ?>
    <div class="article"><?= $service['content'] ?></div>
    <div class="cta-strip">
      <p>Нужен точный расчёт по вашим размерам?</p>
      <a class="btn" href="/#contacts">Получить бесплатный замер</a>
    </div>
  </div>
</section>