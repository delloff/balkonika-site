<?php
// Маршруты сайта Balkonika: URL → контроллер.
if (!function_exists('lynx_get')) {
    return; // контекст админки: маршруты не нужны
}

lynx_get('/',              __DIR__ . '/controllers/home.php');
lynx_post('/callback',     __DIR__ . '/controllers/callback.php', false);
lynx_get('/uslugi',        __DIR__ . '/controllers/uslugi.php');
lynx_get('/prices',        __DIR__ . '/controllers/prices.php');
lynx_get('/gallery',       __DIR__ . '/controllers/gallery.php');
lynx_get('/sitemap.xml',   __DIR__ . '/controllers/sitemap.php', false);