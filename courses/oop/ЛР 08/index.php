<?php
declare(strict_types=1);

use Core\ErrorHandler;

require __DIR__ . '/config/init.php';
require ROOT . '/core/ErrorHandler.php';

$handler = new ErrorHandler();
$path = PHP_SAPI === 'cli'
    ? '/' . ($argv[1] ?? '')
    : parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

switch ($path) {
    case '/':
    case '/index.php':
        $title = 'ЛР № 8. Обработка ошибок';
        require ROOT . '/errors/layout.php';
        break;

    case '/exception':
        throw new RuntimeException('Проверочное исключение', 10);

    case '/warning':
        echo $undefinedVariable;
        break;

    case '/undefined':
        oopLabUndefinedFunction();
        break;

    case '/fatal':
        echo 'Этот незавершённый вывод удалится из буфера.';
        require ROOT . '/core/demoFunction.php';
        require ROOT . '/core/demoFunction.php';
        break;

    default:
        $handler->notFound();
}
