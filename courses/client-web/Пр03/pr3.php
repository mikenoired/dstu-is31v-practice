<?php
declare(strict_types=1);
require __DIR__ . '/layout.php';

function square(int $x): int
{
    return $x ** 2;
}

pageStart('Практическая работа № 3. Циклы и функции');
?>
<div class="table-wrap">
<table>
    <caption>Таблица 10 × 10</caption>
    <tbody>
    <?php for ($row = 0; $row < 10; $row++): ?>
        <tr>
        <?php for ($column = 1; $column <= 10; $column++): ?>
            <td><?= $row * 10 + $column ?></td>
        <?php endfor; ?>
        </tr>
    <?php endfor; ?>
    </tbody>
</table>
</div>
<br>
<table>
    <caption>Табулирование y = x²</caption>
    <thead><tr><th scope="col">x</th><th scope="col">y</th></tr></thead>
    <tbody>
    <?php for ($x = 1; $x <= 20; $x++): ?>
        <tr><td><?= $x ?></td><td><?= square($x) ?></td></tr>
    <?php endfor; ?>
    </tbody>
</table>
<?php pageEnd(); ?>
