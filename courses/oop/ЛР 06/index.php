<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
     header('Content-Type: text/plain; charset=UTF-8');
 }

use Core\Controller as CoreController;
use Project\Controller as ProjectController;
use Project\Test;
use Market\Cart\Cart as MarketCart;
use Shop\Cart\Cart as ShopCart;

require __DIR__ . '/core/Controller.php';
require __DIR__ . '/project/Controller.php';
require __DIR__ . '/modules/marketCart.php';
require __DIR__ . '/modules/shopCart.php';
require __DIR__ . '/core/admin/Model.php';
require __DIR__ . '/core/users/storage/Data.php';
require __DIR__ . '/project/Test.php';

$test = new Test();
echo "ЛР № 6. Пространства имён\n\n";
foreach ([new CoreController(), new ProjectController(), new MarketCart(), new ShopCart(), $test->model, $test->data] as $object) {
    echo get_class($object) . PHP_EOL;
}
