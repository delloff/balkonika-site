<?php
$balcon = $pdo->query("SELECT * FROM price_balcon WHERE published = 1 ORDER BY `order`, id")->fetchAll();
$loggia = $pdo->query("SELECT * FROM price_loggia WHERE published = 1 ORDER BY `order`, id")->fetchAll();
$extras = $pdo->query("SELECT * FROM price_extra WHERE published = 1 ORDER BY `order`, id")->fetchAll();
$sys_page = get_page_by_slug('prices');
$seo = get_seo('page', (int)$sys_page['id']);
$page_meta_title = $seo['meta_title'];
$page_meta_desc = $seo['meta_desc'];
require_once THEME_DIR . '/templates/header.php';
require_once THEME_DIR . '/templates/prices.php';
require_once THEME_DIR . '/templates/footer.php';
exit;