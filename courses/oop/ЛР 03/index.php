<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
     header('Content-Type: text/plain; charset=UTF-8');
 }

require __DIR__ . '/APP/Product.php';
require __DIR__ . '/APP/Cart.php';

$cart = new Cart();
echo "ЛР № 3. Корзина товаров\n\n";

foreach ([new Product('Блокнот', 150, 2), new Product('Ручка', 35, 3), new Product('Линейка', 50, 1)] as $product) {
    $cart->add($product);
    printf("%s: %.2f ₽ × %d = %.2f ₽\n", $product->getName(), $product->getPrice(), $product->getQuantity(), $product->getCost());
}

printf("В корзине %d ед., общая стоимость %.2f ₽\n", $cart->getTotalQuantity(), $cart->getTotalCost());
$cart->remove('Ручка');
printf("После удаления позиции «Ручка»: %d ед., %.2f ₽\n", $cart->getTotalQuantity(), $cart->getTotalCost());
