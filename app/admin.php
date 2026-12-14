<?php
// Интеграция админки сайта Balkonika с ядром: меню + схема сохранения прайсов.

/** Разделы сайдбара админки (хук ядра) */
function site_admin_menu(): array {
    return [
        [
            'title' => 'Прайс',
            'items' => [
                ['url' => '/admin/price-balcon.php', 'icon' => '🏠', 'label' => 'Балкон', 'active' => 'price-balcon'],
                ['url' => '/admin/price-loggia.php', 'icon' => '🪟', 'label' => 'Лоджия', 'active' => 'price-loggia'],
                ['url' => '/admin/price-extra.php',  'icon' => '➕', 'label' => 'Допы',   'active' => 'price-extra'],
                ['url' => '/admin/price-other.php',  'icon' => '⋯',  'label' => 'Прочее', 'active' => 'price-other'],
            ],
        ],
    ];
}

/** Таблицы сайта для admin/api/save.php (хук ядра) */
function site_save_schema(): array {
    return [
        'price_balcon' => ['name'=>'str','price_base'=>'int','price_per_m'=>'int','row_type'=>'str','published'=>'bool','order'=>'int'],
        'price_loggia' => ['name'=>'str','price_base'=>'int','price_per_m'=>'int','row_type'=>'str','published'=>'bool','order'=>'int'],
        'price_extra'  => ['name'=>'str','price_unit'=>'int','published'=>'bool','order'=>'int'],
        'price_other'  => ['name'=>'str','price'=>'int','unit'=>'str','published'=>'bool','order'=>'int'],
    ];
}