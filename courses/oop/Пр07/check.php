<?php
require __DIR__ . '/layout.php';

$path = __DIR__ . '/f1.txt';
pageStart('Наличие и права доступа к f1.txt');
?>
<ul>
    <li>Файл существует: <?= is_file($path) ? 'да' : 'нет' ?>.</li>
    <li>Доступен для чтения: <?= is_readable($path) ? 'да' : 'нет' ?>.</li>
    <li>Доступен для записи: <?= is_writable($path) ? 'да' : 'нет' ?>.</li>
</ul>
<p><a href="index.php">К списку операций</a></p>
<?php pageEnd(); ?>
