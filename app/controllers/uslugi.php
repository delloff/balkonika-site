<?php
$categories = [];
$cats = $pdo->query("SELECT * FROM service_cats WHERE published = 1 ORDER BY `order`, id");
foreach ($cats->fetchAll() as $cat) {
    $svcs = $pdo->prepare("SELECT * FROM services WHERE category = ? AND published = 1 ORDER BY `order`, id");
    $svcs->execute([$cat['name']]);
    $categories[] = ['cat' => $cat, 'services' => $svcs->fetchAll()];
}
$sys_page = get_page_by_slug('uslugi');
$seo = get_seo('page', (int)$sys_page['id']);
$page_meta_title = $seo['meta_title'];
$page_meta_desc = $seo['meta_desc'];
require_once THEME_DIR . '/templates/header.php';
require_once THEME_DIR . '/templates/services.php';
require_once THEME_DIR . '/templates/footer.php';
exit;