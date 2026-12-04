<?php
// faceit.php — промежуточный слой для StreamElements
// Ключ берётся ТОЛЬКО из переменной окружения, в коде его быть не должно.

$apiKey = getenv('FACEIT_API_TOKEN');
$nickname = $_GET['nick'] ?? 'd0la5';

if (empty($apiKey)) {
    // Никаких ключей в выводе — только нейтральное сообщение
    echo "Ошибка конфигурации";
    exit;
}

// Запрос к официальному FACEIT Data API v4
$url = 'https://open.faceit.com/data/v4/players?nickname=' . urlencode($nickname);
$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer ' . $apiKey,
        'Accept: application/json',
    ],
    CURLOPT_TIMEOUT => 10,
]);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode !== 200 || $response === false) {
    echo "Игрок не найден";
    exit;
}

$data = json_decode($response, true);

// Извлекаем CS2 статистику (структура: games -> cs2 -> faceit_elo / skill_level)
$cs2 = $data['games']['cs2'] ?? null;
if (!$cs2) {
    echo "Нет данных CS2";
    exit;
}

$elo   = $cs2['faceit_elo'] ?? '—';
$level = $cs2['skill_level'] ?? '—';

// Выводим только короткую строку (StreamElements обрезает до 400 байт)
echo "LVL: {$level}, ELO: {$elo}";
