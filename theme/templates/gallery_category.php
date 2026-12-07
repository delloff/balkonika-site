<section class="page">
  <div class="wrap">
    <div class="breadcrumbs"><a href="/gallery/">Галерея</a> / <?= e($gallery_category['name']) ?></div>
    <span class="kick">📸 Галерея</span>
    <h1><?= e($gallery_category['name']) ?></h1>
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