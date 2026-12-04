<?php
declare(strict_types=1);
require __DIR__ . '/files.php';

$operation = filter_input(INPUT_POST, 'operation');
$line = filter_input(INPUT_POST, 'line');
$number = filter_input(INPUT_POST, 'number', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);
try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        throw new InvalidArgumentException('Используйте форму на главной странице.', 405);
    }
    if ($operation === 'append' && is_string($line) && trim($line) !== ''
        && mb_strlen($line) <= 250 && !preg_match('/[\r\n]/', $line)) {
        [$before, $after] = editData('append', trim($line));
        $title = 'Строка дописана';
    } elseif ($operation === 'delete' && is_int($number)) {
        [$before, $after] = editData('delete', (string) $number);
        $title = "Удалена строка № $number";
    } else {
        throw new InvalidArgumentException('Введите одну строку текста или положительный номер строки.', 422);
    }
} catch (InvalidArgumentException $error) {
    http_response_code($error->getCode());
} catch (OutOfBoundsException $error) {
    http_response_code(422);
} catch (RuntimeException $error) {
    http_response_code(500);
}

pageStart($title ?? 'Операция с файлом');
if (isset($error)): ?>
    <p class="notice error"><?= e($error->getMessage()) ?></p>
<?php else: ?>
    <h2>До изменения</h2>
    <pre><?= e($before === '' ? '(пусто)' : $before) ?></pre>
    <h2>После изменения</h2>
    <pre><?= e($after === '' ? '(пусто)' : $after) ?></pre>
<?php endif; ?>
<p><a href="index.php">К списку операций</a></p>
<?php pageEnd(); ?>
