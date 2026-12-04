<?php
declare(strict_types=1);
require dirname(__DIR__) . '/database.php';

startWebSession();
requireFormPost();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);
if (!is_int($id)) {
    flash('users', 'Укажите положительный целочисленный ID.', true);
    redirect('index.php');
}

try {
    $connection = db();
    $statement = $connection->prepare('DELETE FROM users WHERE id = ?');
    $statement->bind_param('i', $id);
    $statement->execute();
    if ($statement->affected_rows === 1) {
        flash('users', "Пользователь с ID $id удалён.");
    } else {
        flash('users', "Пользователь с ID $id не найден.", true);
    }
    $connection->close();
} catch (mysqli_sql_exception $error) {
    error_log($error->getMessage());
    flash('users', 'Не удалось удалить пользователя. Проверьте подключение к MySQL.', true);
}
redirect('index.php');
