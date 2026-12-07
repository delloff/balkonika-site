<?php
// ===== ОБРАЗЕЦ КОНФИГА =====
// Скопируй этот файл в config.php и заполни своими данными:
//   copy config.example.php config.php
//   nano config.php  (или открой в VSCode)

// ===== Подключение к БД =====
define('DB_HOST', 'localhost');
define('DB_NAME', 'имя_базы');          // ← заменить на своё
define('DB_USER', 'пользователь');       // ← заменить на своё
define('DB_PASS', 'пароль');             // ← заменить на своё
define('DB_CHARSET', 'utf8mb4');

// ===== Пути =====
define('ROOT_DIR', __DIR__);
define('THEME_DIR', __DIR__ . '/theme');
define('ASSETS_URL', '/assets');
define('UPLOADS_DIR', ROOT_DIR . '/uploads');
define('UPLOADS_URL', '/uploads');

// ===== Сессия (нужна для админки) =====
session_start();

// ===== lynxcore =====
define('CORE_VERSION', require __DIR__ . '/core/version.php');
define('SITE_NAME', 'НАЗВАНИЕ САЙТА');   // ← заменить: «БАЛКОНИКА», «МАСТЕР НА ЧАС» и т.д.
define('SITE_DOMAIN', 'domain.by');      // ← заменить на реальный домен