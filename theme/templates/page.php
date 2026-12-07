<?php
$slug_low = mb_strtolower($page['slug']);
$is_contacts = str_contains($slug_low, 'kontakt') || str_contains($slug_low, 'contact');
$site = get_site_settings();
?>
<section class="page">
  <div class="wrap">
    <div class="breadcrumbs"><a href="/">Главная</a> / <?= e($page['title']) ?></div>
    <h1><?= e($page['title']) ?></h1>
    
    <?php if ($is_contacts): ?>
    <ul class="c-list" style="margin:26px 0">
      <li><span class="c-ic">📍</span><span><b><?= e($site['address'] ?? 'г. Минск') ?></b><span>Выезд замерщика — бесплатно</span></span></li>
      <li><span class="c-ic">🕘</span><span><b><?= e($site['work_time'] ?? 'Пн-Сб 9:00-21:00') ?></b><span>Замер — в удобное для вас время</span></span></li>
      <li><span class="c-ic">🗺️</span><span><b>Минск и Минская область</b><span>Работаем круглый год</span></span></li>
    </ul>
    <div style="display:grid;gap:10px;margin-bottom:30px">
      <a class="c-phone" style="margin-top:0" href="tel:<?= e($site['phone'] ?? '') ?>"><img class="op-img op-lg" src="<?= ASSETS_URL ?>/images/A1.ico" alt="A1"><?= e($site['phone_display'] ?? '') ?></a>
      <a class="c-phone" style="margin-top:0" href="tel:<?= e($site['phone2'] ?? '') ?>"><img class="op-img op-lg" src="<?= ASSETS_URL ?>/images/MTC.ico" alt="МТС"><?= e($site['phone2_display'] ?? '') ?></a>
    </div>
    <?php endif; ?>
    
    <div class="article"><?= $page['content'] ?></div>
    
    <div class="cta-strip">
      <p>Остались вопросы? Позвоните — проконсультируем бесплатно.</p>
      <a class="btn" href="/#contacts">Получить бесплатный замер</a>
    </div>
  </div>
</section>