<?php
require __DIR__ . '/files.php';

try {
    $file = openData(__DIR__ . '/f1.txt', 'rb');
} catch (RuntimeException $error) {
    http_response_code(500);
}
pageStart('Построчное чтение через fgets()');
if (isset($error)): ?>
    <p class="notice error"><?= e($error->getMessage()) ?></p>
<?php else: ?>
    <ol>
    <?php $lineCount = 0;
    while (($line = fgets($file)) !== false):
        $lineCount++; ?>
        <li><?= e(rtrim($line, "\r\n")) ?></li>
    <?php endwhile;
    fclose($file); ?>
    </ol>
    <p>Количество строк: <?= $lineCount ?>.</p>
<?php endif; ?>
<p><a href="index.php">К списку операций</a></p>
<?php pageEnd(); ?>
