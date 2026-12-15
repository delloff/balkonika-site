<?php
$gallery_categories = $pdo->query("
    SELECT gc.*, (SELECT COUNT(*) FROM gallery_images gi WHERE gi.category = gc.name) AS photos_count
    FROM gallery_cats gc ORDER BY gc.`order`, gc.id
")->fetchAll();
$gallery_images = $pdo->query("SELECT * FROM gallery_images ORDER BY `order`, id")->fetchAll();
$sys_page = get_page_by_slug('gallery');
$seo = get_seo('page', (int)$sys_page['id']);
$page_meta_title = $seo['meta_title'];
$page_meta_desc = $seo['meta_desc'];
require_once THEME_DIR . '/templates/header.php';
require_once THEME_DIR . '/templates/gallery.php';
require_once THEME_DIR . '/templates/footer.php';
exit;