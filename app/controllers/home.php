<?php
$services = get_home_services();
$reviews = get_home_reviews();
$calc_data = get_calc_data();
$before_after = get_first_before_after();
$site = get_site_settings();
$sys_page = get_page_by_slug('home');
$seo = get_seo('page', (int)$sys_page['id']);
$page_meta_title = $seo['meta_title'];
$page_meta_desc = $seo['meta_desc'];
require_once THEME_DIR . '/templates/header.php';
require_once THEME_DIR . '/templates/home.php';
require_once THEME_DIR . '/templates/footer.php';
exit;