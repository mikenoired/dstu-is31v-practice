<?php
require __DIR__ . '/layout.php';

$lines = @file(__DIR__ . '/f1.txt', FILE_IGNORE_NEW_LINES);
if ($lines === false) {
    http_response_code(500);
}
pageStart('Чтение файла в массив через file()');
if ($lines === false): ?>
    <p class="notice error">Не удалось прочитать файл f1.txt.</p>
<?php else: ?>
    <table>
        <thead><tr><th scope="col">Индекс</th><th scope="col">Строка</th></tr></thead>
        <tbody>
        <?php foreach ($lines as $index => $line): ?>
            <tr><td><?= $index ?></td><td><?= e($line) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<p><a href="index.php">К списку операций</a></p>
<?php pageEnd(); ?>
