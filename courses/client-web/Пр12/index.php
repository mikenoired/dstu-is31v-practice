<?php
declare(strict_types=1);
require __DIR__ . '/layout.php';
require dirname(__DIR__) . '/database.php';

startWebSession();
pageStart('Практическая работа № 12. Авторизация');
?>
<form action="php/login.php" method="post">
    <input type="hidden" name="csrf" value="<?= e(formToken()) ?>">
    <label for="login">Логин *</label>
    <input id="login" name="login" required maxlength="30" autocomplete="username" autocorrect="off" autocapitalize="none" spellcheck="false">
    <label for="password">Пароль *</label>
    <input id="password" name="password" type="password" required autocomplete="current-password">
    <button type="submit">Войти</button>
</form>
<?php pageEnd(); ?>
