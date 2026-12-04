<?php
declare(strict_types=1);
require __DIR__ . '/layout.php';
require dirname(__DIR__) . '/database.php';

startWebSession();
$notice = takeFlash('authorization');
$account = $_SESSION['web_account'] ?? null;
header('Cache-Control: no-store');

pageStart('Результат авторизации');
if ($notice !== null) {
    $class = $notice['error'] ? 'notice error' : 'notice';
    echo '<p class="' . $class . '" role="status">' . e($notice['message']) . '</p>';
}
if ($account !== null): ?>
    <p>Здравствуйте, <?= e($account['name']) ?>.</p>
    <form action="php/logout.php" method="post">
        <input type="hidden" name="csrf" value="<?= e(formToken()) ?>">
        <button type="submit">Завершить сеанс</button>
    </form>
<?php else: ?>
    <p><a href="index.php">Перейти к форме входа</a></p>
<?php endif;
pageEnd(); ?>
