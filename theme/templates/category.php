<section class="page">
  <div class="wrap">
    <div class="breadcrumbs"><a href="/uslugi/">Услуги</a> / <?= e($category['name']) ?></div>
    <span class="kick"><?= e($category['icon']) ?> <?= e($category['name']) ?></span>
    <h1><?= e($category['name']) ?> <em>в Минске</em></h1>
    <p class="sub"><?= e($category['description']) ?></p>
    <?php if (!empty($category['content'])): ?>
    <div class="cat-content"><?= $category['content'] ?></div>
    <?php endif; ?>
    <div>
      <?php foreach ($services as $i => $s): $pf = get_price_from($s['title']); ?>
      <a class="srow" href="/<?= e($category['slug']) ?>/<?= e($s['slug']) ?>/">
        <span class="num"><?= sprintf('%02d', $i + 1) ?></span>
        <span class="txt">
          <h3><?= e($s['title']) ?></h3>
          <p><?= e($s['short']) ?></p>
        </span>
        <?php if ($pf): ?><span class="price"><?= e($pf) ?></span><?php endif; ?>
        <span class="arr">→</span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>