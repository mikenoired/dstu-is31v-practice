<?php
declare(strict_types=1);
require dirname(__DIR__) . '/database.php';

startWebSession();
requireFormPost();
$login = trim(postText('login'));
$name = trim(postText('name'));
$email = trim(postText('email'));
$password = postText('password');

if (!preg_match('/\A[A-Za-z]{5,30}\z/', $login)
    || mb_strlen($name) > 30
    || ($email !== '' && (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)))
    || !validPassword($password)) {
    flash('users', 'Проверьте логин, пароль до 72 байт и заполненные дополнительные поля.', true);
    redirect('index.php');
}

try {
    $connection = db();
    $statement = $connection->prepare('SELECT id FROM users WHERE login = ?');
    $statement->bind_param('s', $login);
    $statement->execute();
    if ($statement->get_result()->fetch_assoc()) {
        flash('users', 'Такой логин уже зарегистрирован.', true);
    } else {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $name = $name === '' ? null : $name;
        $email = $email === '' ? null : $email;
        $insert = $connection->prepare('INSERT INTO users (login, password, name, email) VALUES (?, ?, ?, ?)');
        $insert->bind_param('ssss', $login, $hash, $name, $email);
        $insert->execute();
        flash('users', 'Пользователь добавлен.');
    }
    $connection->close();
} catch (mysqli_sql_exception $error) {
    if ($error->getCode() === 1062) {
        flash('users', 'Такой логин или адрес уже зарегистрирован.', true);
    } else {
        error_log($error->getMessage());
        flash('users', 'Не удалось добавить пользователя. Проверьте подключение к MySQL.', true);
    }
}
redirect('index.php');
