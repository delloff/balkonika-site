<?php
$site           = get_site_settings();
$menu_pages     = get_menu_pages();
$nav_categories = get_nav_categories();
$gallery_cats   = get_gallery_cats();

$default_title = 'Отделка балконов и лоджий в Минске под ключ — Балконика';
$default_desc  = 'Отделка балконов и лоджий под ключ в Минске: утепление, остекление ПВХ, обшивка вагонкой. Фиксированная цена в договоре от 1 800 BYN, гарантия 2 года. Бесплатный замер.';

// Приоритет: поле из SEO-таблицы → значение, заданное маршрутом → дефолт
$page_title = (!empty($page_meta_title) ? $page_meta_title : null) ?? $page_title ?? $default_title;
$page_desc  = (!empty($page_meta_desc)  ? $page_meta_desc  : null) ?? $page_desc  ?? $default_desc;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($page_title) ?></title>
<meta name="description" content="<?= e($page_desc) ?>">
<!-- Open Graph: превью при шаринге в мессенджерах/соцсетях -->
<meta property="og:title" content="<?= e($page_title) ?>">
<meta property="og:description" content="<?= e($page_desc) ?>">
<meta property="og:type" content="website">
<meta property="og:url" content="https://<?= e(SITE_DOMAIN . ($_SERVER['REQUEST_URI'] ?? '/')) ?>">
<meta name="theme-color" content="#F6F6F3">
<link rel="icon" type="image/png" href="<?= ASSETS_URL ?>/images/logo.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Yanone+Kaffeesatz:wght@200..700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= ASSETS_URL ?>/css/site.css">
</head>
<body>
<div class="tapebar hazard" aria-hidden="true"></div>
<header id="hd">
<div class="wrap hd">
<a class="logo" href="/"><span class="logo-img"><img src="<?= ASSETS_URL ?>/images/logo.png" alt=""></span>БАЛКОНИКА</a>
<nav aria-label="Основная навигация">
<div class="drop">
<a href="/uslugi/">Услуги<span class="drop-arr" aria-hidden="true">▾</span></a>
<div class="mega">
<div class="mega-inner">
<?php foreach ($nav_categories as $cat): ?>
<div class="mega-col">
<h4><a href="/<?= e($cat['slug']) ?>/"><span class="mega-ico"><?= e($cat['icon']) ?></span><?= e($cat['name']) ?></a></h4>
<?php if ($cat['svc_count'] > 1): ?>
<ul>
<?php foreach (get_services_by_category($cat['name']) as $s): ?>
<li><a href="/<?= e($cat['slug']) ?>/<?= e($s['slug']) ?>/"><?= e($s['title']) ?></a></li>
<?php endforeach; ?>
</ul>
<?php endif; ?>
</div>
<?php endforeach; ?>
<div class="mega-col">
<h4><a href="/gallery/"><span class="mega-ico">📸</span>Фото</a></h4>
<ul>
<?php foreach ($gallery_cats as $g): ?>
<li><a href="/gallery/<?= e($g['slug']) ?>/"><?= e($g['name']) ?></a></li>
<?php endforeach; ?>
</ul>
</div>
</div>
</div>
</div>
<a href="/#calc">Калькулятор</a>
<a href="/prices/">Цены</a>
<a href="/gallery/">Галерея</a>
<?php foreach ($menu_pages as $p): ?>
<a href="/<?= e($p['slug']) ?>/"><?= e($p['title']) ?></a>
<?php endforeach; ?>
</nav>
<div class="hd-hours"><b>9<sup>00</sup> – 21<sup>00</sup></b><span>Без выходных</span></div>
<div class="hd-phones">
<a class="hd-phone" href="tel:<?= e($site['phone'] ?? '') ?>"><img class="op-img" src="<?= ASSETS_URL ?>/images/A1.ico" alt="A1"><?= e($site['phone_display'] ?? '') ?></a>
<a class="hd-phone" href="tel:<?= e($site['phone2'] ?? '') ?>"><img class="op-img" src="<?= ASSETS_URL ?>/images/MTC.ico" alt="МТС"><?= e($site['phone2_display'] ?? '') ?></a>
</div>
<button class="burger" id="burger" aria-label="Открыть меню" aria-expanded="false" aria-controls="mnav"><span></span><span></span><span></span></button>
</div>
<div class="mnav" id="mnav">
<a href="/uslugi/">Услуги</a>
<?php foreach ($nav_categories as $cat): ?>
<?php if ($cat['svc_count'] > 1): ?>
<button class="mnav-toggle" type="button" aria-expanded="false"><?= e($cat['name']) ?><span class="mnav-arr" aria-hidden="true">▾</span></button>
<div class="mnav-drop">
<?php foreach (get_services_by_category($cat['name']) as $s): ?>
<a class="mnav-sub" href="/<?= e($cat['slug']) ?>/<?= e($s['slug']) ?>/"><?= e($s['title']) ?></a>
<?php endforeach; ?>
</div>
<?php else: ?>
<a class="mnav-h" href="/<?= e($cat['slug']) ?>/"><?= e($cat['name']) ?></a>
<?php endif; ?>
<?php endforeach; ?>
<a href="/#calc">Калькулятор</a>
<a href="/prices/">Цены</a>
<a href="/gallery/">Галерея</a>
<?php foreach ($menu_pages as $p): ?>
<a href="/<?= e($p['slug']) ?>/"><?= e($p['title']) ?></a>
<?php endforeach; ?>
<a href="tel:<?= e($site['phone'] ?? '') ?>" style="font-weight:700;border:0">📞 <?= e($site['phone_display'] ?? '') ?> (A1)</a>
<a href="tel:<?= e($site['phone2'] ?? '') ?>" style="font-weight:700;border:0">📞 <?= e($site['phone2_display'] ?? '') ?> (МТС)</a>
</div>
</header>
<main>