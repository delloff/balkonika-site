<section class="page">
  <div class="wrap">
    <span class="kick">Услуги</span>
    <h1>Что мы делаем <em>под ключ</em></h1>
    <p class="sub">От демонтажа старой обшивки до финальной уборки. Все работы — своя бригада, без субподряда.</p>
    <div class="cat-grid">
      <?php foreach ($categories as $item): $cat = $item['cat']; $cnt = count($item['services']); ?>
      <a class="cat-card" href="/<?= e($cat['slug']) ?>/">
        <span class="ico"><?= e($cat['icon']) ?></span>
        <h3><?= e($cat['name']) ?></h3>
        <p><?= e($cat['description']) ?></p>
        <span class="cnt"><?= plural($cnt, 'услуга', 'услуги', 'услуг') ?></span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if (!empty($sys_page['content'])): ?>
<section class="sys-content wrap">
  <?= $sys_page['content'] ?>
</section>
<?php endif; ?>