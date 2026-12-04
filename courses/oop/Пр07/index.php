<?php
require __DIR__ . '/layout.php';

pageStart('Практическая работа № 7. Файлы');
?>
<nav aria-label="Операции чтения">
    <ul>
        <li><a href="check.php">Проверить наличие и права доступа</a></li>
        <li><a href="read.php">Прочитать файл целиком</a></li>
        <li><a href="numbered.php">Вывести строки с нумерацией</a></li>
        <li><a href="array.php">Прочитать файл в массив</a></li>
    </ul>
</nav>
<h2 id="append-heading">Дополнение файла f1_1.txt</h2>
<form action="edit.php" method="post" aria-labelledby="append-heading">
    <input type="hidden" name="operation" value="append">
    <label for="line">Новая строка *</label>
    <input id="line" name="line" required maxlength="250">
    <button type="submit">Дополнить файл</button>
</form>
<h2 id="delete-heading">Удаление строки из файла f1_1.txt</h2>
<form action="edit.php" method="post" aria-labelledby="delete-heading">
    <input type="hidden" name="operation" value="delete">
    <label for="number">Номер строки *</label>
    <input id="number" name="number" type="number" min="1" required>
    <button type="submit">Удалить строку</button>
</form>
<?php pageEnd(); ?>
