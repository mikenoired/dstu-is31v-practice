<?php
declare(strict_types=1);
require __DIR__ . '/layout.php';
require dirname(__DIR__) . '/database.php';

startWebSession();
$notice = takeFlash('registration');
$old = $_SESSION['registration_input'] ?? [];
unset($_SESSION['registration_input']);
pageStart('Практическая работа № 13. Регистрация');
if ($notice !== null): ?>
    <p class="notice<?= $notice['error'] ? ' error' : '' ?>" role="status"><?= e($notice['message']) ?></p>
<?php endif; ?>
<form action="register.php" method="post">
    <label for="login">Логин *</label>
    <input type="hidden" name="csrf" value="<?= e(formToken()) ?>">
    <input id="login" name="login" value="<?= e($old['login'] ?? '') ?>" required minlength="5" maxlength="30" pattern="[A-Za-z]{5,30}" aria-describedby="login-help" autocomplete="username" autocorrect="off" autocapitalize="none" spellcheck="false">
    <p><small id="login-help">От 5 до 30 букв латиницы.</small></p>
    <label for="name">Имя *</label>
    <input id="name" name="name" value="<?= e($old['name'] ?? '') ?>" required minlength="3" maxlength="30" pattern="[A-Za-zА-Яа-яЁё]{3,30}" aria-describedby="name-help" autocomplete="name">
    <p><small id="name-help">От 3 до 30 латинских или русских букв.</small></p>
    <label for="email">Электронная почта *</label>
    <input id="email" name="email" value="<?= e($old['email'] ?? '') ?>" type="email" required maxlength="254" autocomplete="email" autocorrect="off" autocapitalize="none" spellcheck="false">
    <label for="password">Пароль *</label>
    <input id="password" name="password" type="password" required autocomplete="new-password">
    <button type="submit">Зарегистрироваться</button>
</form>
<?php if ($notice !== null && !$notice['error']): ?>
    <p><a href="../Пр12/">Войти с новым логином</a></p>
<?php endif;
pageEnd(); ?>
