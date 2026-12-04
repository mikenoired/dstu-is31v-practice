<?php
require __DIR__ . '/menu.php';

pageStart('Практическая работа № 5. Массивы');
navigation('index.php');
?>
<h2>Сортировка пяти чисел</h2>
<form action="sort.php" method="post">
    <?php for ($i = 1; $i <= 5; $i++): ?>
    <label for="number-<?= $i ?>">Число <?= $i ?> *</label>
    <input id="number-<?= $i ?>" name="numbers[]" type="number" step="any" required>
    <?php endfor; ?>
    <button type="submit">Отсортировать</button>
</form>
<?php pageEnd(); ?>
