<?php
require __DIR__ . '/files.php';

$path = __DIR__ . '/f1.txt';
try {
    if (!is_file($path) || !is_readable($path)) {
        throw new RuntimeException('Файл f1.txt отсутствует или недоступен для чтения.');
    }
    $file = openData($path, 'rb');
    try {
        $length = fstat($file)['size'];
        $content = stream_get_contents($file);
        if ($content === false) {
            throw new RuntimeException('Не удалось прочитать файл.');
        }
    } finally {
        fclose($file);
    }
} catch (RuntimeException $error) {
    http_response_code(500);
}
pageStart('Чтение файла целиком');
if (isset($error)): ?>
    <p class="notice error"><?= e($error->getMessage()) ?></p>
<?php else: ?>
    <p>Размер файла в байтах: <?= $length ?>.</p>
    <pre><?= e($content) ?></pre>
<?php endif; ?>
<p><a href="index.php">К списку операций</a></p>
<?php pageEnd(); ?>
