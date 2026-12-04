<?php
declare(strict_types=1);

function db(): mysqli
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $connection = new mysqli(
        getenv('WEB_DB_HOST') ?: '127.0.0.1',
        getenv('WEB_DB_USER') ?: 'root',
        (string) getenv('WEB_DB_PASSWORD'),
        getenv('WEB_DB_NAME') ?: 'vetkal_web',
        (int) (getenv('WEB_DB_PORT') ?: '3306'),
    );
    $connection->set_charset('utf8mb4');
    return $connection;
}

function startWebSession(): void
{
    session_name('VetkalWebSession');
    session_start([
        'use_strict_mode' => 1,
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
}

function formToken(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function requireFormPost(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        http_response_code(405);
        exit('Откройте страницу формы для отправки данных.');
    }
    $token = filter_input(INPUT_POST, 'csrf');
    if (!is_string($token) || !hash_equals(formToken(), $token)) {
        http_response_code(403);
        exit('Срок действия формы истёк. Откройте страницу формы заново.');
    }
}

function postText(string $key): string
{
    $value = filter_input(INPUT_POST, $key);
    return is_string($value) ? $value : '';
}

function validPassword(string $password): bool
{
    return trim($password) !== '' && strlen($password) <= 72 && !str_contains($password, "\0");
}

function flash(string $key, string $message, bool $error = false): void
{
    $_SESSION['flash'][$key] = ['message' => $message, 'error' => $error];
}

function takeFlash(string $key): ?array
{
    $notice = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $notice;
}

function redirect(string $path): never
{
    header("Location: $path", true, 303);
    exit;
}
