<?php
header('Content-Type: application/json');

$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$comment = trim($_POST['comment'] ?? '');
$type = trim($_POST['type'] ?? '');

if ($type) {
    $comment = ($comment ? $comment . "\n" : '') . 'Тип работ: ' . $type;
}

// Валидация телефона
$digits = preg_replace('/\D/', '', $phone);
if (strlen($digits) < 12) {
    echo json_encode(['ok' => false, 'error' => 'Укажите корректный телефон']);
    exit;
}

// Сохраняем в БД и сразу получаем номер заявки
$stmt = $pdo->prepare("
    INSERT INTO requests (name, phone, comment, created_at, processed)
    VALUES (?, ?, ?, NOW(), 0)
");
$stmt->execute([$name, $phone, $comment]);
$newId = (int)$pdo->lastInsertId();

// Отправка в Telegram (если настроен)
$settings = get_site_settings();
$token = $settings['telegram_token'] ?? '';
$chat_id = $settings['telegram_chat_id'] ?? '';

if ($token && $chat_id) {
    $tel = '+' . preg_replace('/\D/', '', $phone);
    $text = "🔔 Заявка №" . $newId . "\n";
    $text .= "👤 Имя: " . e($name ?: '—') . "\n";
    $text .= "📞 Телефон: <a href=\"tel:" . $tel . "\">" . e($tel) . "</a>";
    if ($comment) {
        $lines = preg_split('/\r\n|\r|\n/', trim($comment));
        if (count($lines) > 1) {
            $text .= "\n🧾 " . e(array_shift($lines));
            $total = null;
            $last = end($lines);
            if (mb_stripos($last, 'ИТОГО') === 0) $total = array_pop($lines);
            foreach ($lines as $ln) $text .= "\n • " . e($ln);
            if ($total !== null) $text .= "\n💰 " . e($total);
        } else {
            $text .= "\n💬 " . e($comment);
        }
    }

    $url_tg = "https://api.telegram.org/bot{$token}/sendMessage";
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url_tg,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode([
            'chat_id' => $chat_id,
            'text' => $text,
            'parse_mode' => 'HTML',
        ]),
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
    ]);
    curl_exec($ch);
    curl_close($ch);
}

echo json_encode(['ok' => true, 'id' => $newId]);
exit;