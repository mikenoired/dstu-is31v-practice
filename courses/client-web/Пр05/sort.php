<?php
declare(strict_types=1);
require __DIR__ . '/menu.php';

$values = filter_input(INPUT_POST, 'numbers', FILTER_DEFAULT, FILTER_REQUIRE_ARRAY);
$numbers = [];
if (is_array($values) && count($values) === 5) {
    foreach ($values as $value) {
        if (!is_string($value) || !is_numeric($value) || !is_finite((float) $value)) {
            break;
        }
        $numbers[] = $value + 0;
    }
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
} elseif (count($numbers) !== 5) {
    http_response_code(422);
}

pageStart('Результат сортировки');
navigation('');
if (count($numbers) === 5) {
    echo '<p>Исходные значения: ' . e(implode(', ', $numbers)) . '.</p>';
    sort($numbers, SORT_NUMERIC);
    echo '<p class="notice">По возрастанию: ' . e(implode(', ', $numbers)) . '.</p>';
} else {
    echo '<p class="notice error">Укажите ровно пять конечных чисел.</p>';
}
pageEnd();
