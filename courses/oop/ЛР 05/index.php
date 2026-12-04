<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
     header('Content-Type: text/plain; charset=UTF-8');
 }

require __DIR__ . '/APP/ArraySumHelper.php';

$numbers = [2, -3, 5, 0];
printf("ЛР № 5. Статические методы\n\nМассив: %s\n", implode(', ', $numbers));
printf("Сумма первой степени: %s\n", ArraySumHelper::getSum1($numbers));
printf("Сумма квадратов: %s\n", ArraySumHelper::getSum2($numbers));
printf("Сумма кубов: %s\n", ArraySumHelper::getSum3($numbers));
printf("Сумма четвёртых степеней: %s\n", ArraySumHelper::getSum4($numbers));
