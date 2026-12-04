<?php
declare(strict_types=1);

$password = getenv('OOP_DB_PASSWORD');

return [
    'host' => getenv('OOP_DB_HOST') ?: '127.0.0.1',
    'port' => getenv('OOP_DB_PORT') ?: '3306',
    'dbname' => getenv('OOP_DB_NAME') ?: 'test',
    'login' => getenv('OOP_DB_USER') ?: 'mysql',
    'password' => $password === false ? '' : $password,
];
