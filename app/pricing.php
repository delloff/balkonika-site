<?php
// Прайс-логика сайта Balkonika (вынесена из ядра lynxcore).
// Ядро про балконы/лоджии ничего не знает — вся специфика тут.

/** Данные для калькулятора */
function get_calc_data(): array {
    $pdo = db();
    return [
        'balcon' => $pdo->query("SELECT name, price_base AS base, price_per_m AS per_m, row_type AS type FROM price_balcon WHERE published = 1 ORDER BY `order`, id")->fetchAll(),
        'loggia' => $pdo->query("SELECT name, price_base AS base, price_per_m AS per_m, row_type AS type FROM price_loggia WHERE published = 1 ORDER BY `order`, id")->fetchAll(),
        'extras' => $pdo->query("SELECT name, price_unit AS price FROM price_extra WHERE published = 1 ORDER BY `order`, id")->fetchAll(),
    ];
}

/** Соответствие "услуга → строка прайса" */
const PRICE_MAP = [
    'теплое остекление ПВХ' => 'теплое остекление ПВХ',
    'Раздвижные рамы алюминий' => 'раздвижные рамы алюминий',
    'Раздвижные рамы ОТК' => 'раздвижные рамы ОТК',
    'Французские рамы' => 'французские рамы',
    'Вынос рамы' => 'вынос рамы наружу',
    'Крыши на балкон' => 'козырек',
    'Натуральное дерево' => 'дерево',
    'Натуральная пробка' => 'пробка',
    'Натуральный бамбук' => 'бамбук',
    'Наружная обшивка' => 'наружная обшивка',
    'Укрепление под раму' => 'укрепление под раму',
    'Покраска' => 'покраска',
    'Ламинат' => 'ламинат',
    'Вагонка' => 'вагонка',
    'ЛДСП' => 'ЛДСП',
    'Блок-хаус' => 'блок-хаус',
    'Декоративный камень' => 'декоративный камень',
    'Декоративный кирпич' => 'декоративный кирпич',
    'Декоративная штукатурка' => 'декоративная штукатурка',
    'Внутренняя отделка' => '@min_work',
    'Утепление балкона' => 'утепление балкона',
    'Присоединение лоджии' => 'объединение с комнатой',
    'Шкафы на балкон' => 'шкаф',
];

/**
 * Поиск строки прайса по ключу (или '@min_work').
 * Возвращает ['amount' => int, 'unit' => string] или null.
 */
function price_lookup(string $target): ?array {
    $pdo = db();

    if ($target === '@min_work') {
        $m = $pdo->query("SELECT MIN(price_base) AS m FROM (
            SELECT price_base FROM price_balcon WHERE published = 1 AND row_type = 'work'
            UNION ALL
            SELECT price_base FROM price_loggia WHERE published = 1 AND row_type = 'work'
        ) t")->fetch()['m'];
        return $m ? ['amount' => (int)$m, 'unit' => 'BYN'] : null;
    }

    $key = mb_strtolower($target);

    $stmt = $pdo->prepare("SELECT price_unit AS p FROM price_extra WHERE published = 1 AND LOWER(name) = ? LIMIT 1");
    $stmt->execute([$key]);
    if ($r = $stmt->fetch()) return ['amount' => (int)$r['p'], 'unit' => 'BYN'];

    $stmt = $pdo->prepare("SELECT price AS p, unit FROM price_other WHERE published = 1 AND LOWER(name) = ? LIMIT 1");
    $stmt->execute([$key]);
    if ($r = $stmt->fetch()) return ['amount' => (int)$r['p'], 'unit' => ($r['unit'] ?: 'BYN')];

    $prices = [];
    foreach (['price_balcon', 'price_loggia'] as $t) {
        $stmt = $pdo->prepare("SELECT price_base AS p FROM `$t` WHERE published = 1 AND LOWER(name) = ? LIMIT 1");
        $stmt->execute([$key]);
        if ($r = $stmt->fetch()) $prices[] = (int)$r['p'];
    }
    return $prices ? ['amount' => min($prices), 'unit' => 'BYN'] : null;
}

/** Цена для бейджа карточки на главной. */
function price_for_service_title(string $title): ?array {
    $pdo = db();
    $title = trim($title);

    $catStmt = $pdo->prepare("SELECT name FROM service_cats WHERE LOWER(name) = LOWER(?) LIMIT 1");
    $catStmt->execute([$title]);
    $catName = $catStmt->fetchColumn();
    if ($catName !== false && !isset(PRICE_MAP[$title])) {
        $svcStmt = $pdo->prepare("SELECT title FROM services WHERE category = ? AND published = 1");
        $svcStmt->execute([$catName]);
        $best = null;
        foreach ($svcStmt->fetchAll(PDO::FETCH_COLUMN) as $t) {
            $p = price_lookup(PRICE_MAP[$t] ?? $t);
            if ($p && ($best === null || $p['amount'] < $best['amount'])) $best = $p;
        }
        return $best;
    }

    return price_lookup(PRICE_MAP[$title] ?? $title);
}

/** Строка "от X BYN" для списков и детальной страницы */
function get_price_from(string $title): string {
    $p = price_for_service_title($title);
    return $p ? 'от ' . $p['amount'] . ' ' . $p['unit'] : '';
}