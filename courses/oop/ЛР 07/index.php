<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
     header('Content-Type: text/plain; charset=UTF-8');
 }

use Core\Admin\Controller;
use Core\Admin\PageController;
use Core\User;
use Project\Features\Greeting;
use Project\User\Data;

spl_autoload_register(static function (string $class): void {
    $path = __DIR__ . DIRECTORY_SEPARATOR
        . strtolower(str_replace('\\', DIRECTORY_SEPARATOR, $class)) . '.php';

    if (is_file($path)) {
        require $path;
    }
});

echo "ЛР № 7. Автозагрузка\n\nЗадание 1. Имена путей в нижнем регистре\n";
foreach ([new User(), new Controller(), new Data()] as $object) {
    echo get_class($object) . PHP_EOL;
}

spl_autoload_register(static function (string $class): void {
    $path = __DIR__ . DIRECTORY_SEPARATOR . 'original' . DIRECTORY_SEPARATOR
        . str_replace('\\', DIRECTORY_SEPARATOR, $class) . '.php';

    if (is_file($path)) {
        require $path;
    }
});

echo "\nЗадание 2. Сохранение регистра из методички\n";
echo get_class(new PageController()) . PHP_EOL;

spl_autoload_register(static function (string $class): void {
    $prefix = 'Project\\Features\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $name = substr($class, strlen($prefix));
    $path = __DIR__ . '/actions/' . $name . 'Action.php';
    if (is_file($path)) {
        require $path;
    }
});

echo "\nЗадание 3. Префикс Project\\Features и суффикс Action.php\n";
echo get_class(new Greeting()) . PHP_EOL;
echo class_exists('Project\\Features\\Unknown') ? "Класс найден\n" : "Неизвестный класс корректно пропущен\n";
