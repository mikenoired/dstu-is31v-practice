<?php
declare(strict_types=1);

function connectDatabase(): PDO
{
    $host = getenv('EDU_DB_HOST') ?: '127.0.0.1';
    $port = getenv('EDU_DB_PORT') ?: '3306';
    $database = getenv('EDU_DB_NAME') ?: 'education_is31v';
    $user = getenv('EDU_DB_USER') ?: 'root';
    $password = (string) getenv('EDU_DB_PASSWORD');

    return new PDO(
        "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4",
        $user,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
}
