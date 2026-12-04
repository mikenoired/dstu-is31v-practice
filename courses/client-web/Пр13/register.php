<?php
declare(strict_types=1);
require dirname(__DIR__) . '/database.php';

startWebSession();
requireFormPost();
$login = trim(postText('login'));
$name = trim(postText('name'));
$email = trim(postText('email'));
$password = postText('password');
$errors = [];

if (!preg_match('/\A[A-Za-z]{5,30}\z/', $login)) {
    $errors[] = 'Логин должен содержать от 5 до 30 букв латиницы.';
}
if (!preg_match('/\A[A-Za-zА-Яа-яЁё]{3,30}\z/u', $name)) {
    $errors[] = 'Имя должно содержать от 3 до 30 латинских или русских букв.';
}
if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Введите корректный адрес электронной почты.';
}
if (!validPassword($password)) {
    $errors[] = 'Введите непустой пароль длиной до 72 байт.';
}

if (!$errors) {
    try {
        $connection = db();
        $check = $connection->prepare(
            'SELECT login = ? AS login_exists, email = ? AS email_exists FROM users WHERE login = ? OR email = ?',
        );
        $check->bind_param('ssss', $login, $email, $login, $email);
        $check->execute();
        $matches = $check->get_result()->fetch_all(MYSQLI_ASSOC);
        if (in_array(1, array_column($matches, 'login_exists'), true)) {
            $errors[] = 'Такой логин уже зарегистрирован.';
        }
        if (in_array(1, array_column($matches, 'email_exists'), true)) {
            $errors[] = 'Такой адрес электронной почты уже зарегистрирован.';
        }
        if (!$errors) {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $insert = $connection->prepare('INSERT INTO users (login, password, name, email) VALUES (?, ?, ?, ?)');
            $insert->bind_param('ssss', $login, $hash, $name, $email);
            $insert->execute();
        }
        $connection->close();
    } catch (mysqli_sql_exception $error) {
        if ($error->getCode() === 1062) {
            $errors[] = 'Такой логин или адрес электронной почты уже зарегистрирован.';
        } else {
            error_log($error->getMessage());
            $errors[] = 'Не удалось сохранить данные. Проверьте подключение к MySQL.';
        }
    }
}

if ($errors) {
    $_SESSION['registration_input'] = [
        'login' => mb_substr($login, 0, 30),
        'name' => mb_substr($name, 0, 30),
        'email' => mb_substr($email, 0, 254),
    ];
    flash('registration', implode(' ', $errors), true);
} else {
    flash('registration', 'Регистрация прошла успешно.');
}
redirect('index.php');
