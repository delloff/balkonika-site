<section class="page">
  <div class="wrap">
    <span class="kick">Галерея</span>
    <h1>Наши работы <em>в Минске</em></h1>
    <p class="sub">Реальные объекты после отделки. Кликните по фото, чтобы увеличить.</p>
    
    <div class="cat-grid">
      <?php foreach ($gallery_categories as $gc): ?>
      <a class="cat-card" href="/gallery/<?= e($gc['slug']) ?>/">
        <span class="ico">📸</span>
        <h3><?= e($gc['name']) ?></h3>
        <span class="cnt"><?= (int)$gc['photos_count'] ?> фото</span>
      </a>
      <?php endforeach; ?>
    </div>
    
    <div class="gal">
      <?php foreach ($gallery_images as $img): ?>
      <figure>
        <img src="<?= UPLOADS_URL ?>/<?= e($img['image']) ?>" alt="<?= e($img['title']) ?>" data-lightbox loading="lazy">
        <?php if ($img['title']): ?><figcaption><?= e($img['title']) ?></figcaption><?php endif; ?>
      </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<div class="lightbox" id="lightbox"><img src="" alt=""></div>

<?php if (!empty($sys_page['content'])): ?>
<section class="sys-content wrap">
  <?= $sys_page['content'] ?>
</section>
<?php endif; ?>