<?php
declare(strict_types=1);
require dirname(__DIR__, 2) . '/database.php';

startWebSession();
requireFormPost();
$login = trim(postText('login'));
$password = postText('password');
unset($_SESSION['web_account']);

if ($login !== '' && mb_strlen($login) <= 30 && validPassword($password)) {
    try {
        $connection = db();
        $statement = $connection->prepare('SELECT id, COALESCE(name, login) AS name, password FROM users WHERE login = ?');
        $statement->bind_param('s', $login);
        $statement->execute();
        $user = $statement->get_result()->fetch_assoc();
        $connection->close();
        if ($user !== null && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['web_account'] = ['id' => $user['id'], 'name' => $user['name']];
            flash('authorization', 'Авторизация успешна.');
            redirect('../result.php');
        }
    } catch (mysqli_sql_exception $error) {
        error_log($error->getMessage());
        flash('authorization', 'Сервис авторизации недоступен. Проверьте соединение с MySQL.', true);
        redirect('../result.php');
    }
}
flash('authorization', 'Авторизация неуспешна. Проверьте логин и пароль.', true);
redirect('../result.php');
