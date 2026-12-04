<?php
declare(strict_types=1);
require __DIR__ . '/layout.php';
require dirname(__DIR__) . '/database.php';

startWebSession();
$notice = takeFlash('users');
$users = [];
try {
    $connection = db();
    $users = $connection->query('SELECT id, login, name, email FROM users ORDER BY id')->fetch_all(MYSQLI_ASSOC);
    $connection->close();
} catch (mysqli_sql_exception $error) {
    error_log($error->getMessage());
    http_response_code(503);
    $notice = ['message' => 'Не удалось прочитать список. Проверьте подключение к MySQL.', 'error' => true];
}

pageStart('Практическая работа № 11. Пользователи MySQL');
if ($notice !== null): ?>
    <p class="notice<?= $notice['error'] ? ' error' : '' ?>" role="status"><?= e($notice['message']) ?></p>
<?php endif; ?>
<h2 id="add-heading">Добавить пользователя</h2>
<form action="insert.php" method="post" aria-labelledby="add-heading">
    <input type="hidden" name="csrf" value="<?= e(formToken()) ?>">
    <label for="login">Логин *</label>
    <input id="login" name="login" required minlength="5" maxlength="30" pattern="[A-Za-z]{5,30}" aria-describedby="login-help" autocomplete="username" autocorrect="off" autocapitalize="none" spellcheck="false">
    <p><small id="login-help">От 5 до 30 букв латиницы.</small></p>
    <label for="name">Имя</label>
    <input id="name" name="name" maxlength="30" autocomplete="name">
    <label for="email">Электронная почта</label>
    <input id="email" name="email" type="email" maxlength="254" autocomplete="email" autocorrect="off" autocapitalize="none" spellcheck="false">
    <label for="password">Пароль *</label>
    <input id="password" name="password" type="password" required autocomplete="new-password">
    <button type="submit">Добавить пользователя</button>
</form>
<h2>Зарегистрированные пользователи</h2>
<?php if ($users): ?>
    <div class="table-wrap">
        <table>
            <thead><tr><th scope="col">ID</th><th scope="col">Логин</th><th scope="col">Имя</th><th scope="col">Электронная почта</th></tr></thead>
            <tbody>
            <?php foreach ($users as $user): ?>
                <tr><td><?= $user['id'] ?></td><td><?= e($user['login']) ?></td><td><?= e($user['name'] ?? '—') ?></td><td><?= e($user['email'] ?? '—') ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <p>Список пользователей пуст или недоступен.</p>
<?php endif; ?>
<h2 id="delete-heading">Удалить пользователя</h2>
<form action="delete.php" method="post" aria-labelledby="delete-heading">
    <input type="hidden" name="csrf" value="<?= e(formToken()) ?>">
    <label for="id">ID пользователя *</label>
    <input id="id" name="id" type="number" min="1" required>
    <button type="submit">Удалить по ID</button>
</form>
<?php pageEnd(); ?>
