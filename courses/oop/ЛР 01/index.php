<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
     header('Content-Type: text/plain; charset=UTF-8');
 }

use OpenFields\Worker as OpenWorker;

require __DIR__ . '/APP/OpenFields/Worker.php';
require __DIR__ . '/APP/Worker.php';

echo "ЛР № 1. Свойства и методы\n\n";
$ivan = new OpenWorker();
$ivan->name = 'Иван';
$ivan->age = 25;
$ivan->salary = 1000;
$vasya = new OpenWorker();
$vasya->name = 'Вася';
$vasya->age = 26;
$vasya->salary = 2000;

echo "Задание 1. Открытые поля\n";
printf("Сумма зарплат: %d\nСумма возрастов: %d\n", $ivan->salary + $vasya->salary, $ivan->age + $vasya->age);

$worker = new Worker();
$worker->setName('Иван');
$worker->setAge(25);
$worker->setSalary(1000);
$colleague = new Worker('Вася', 26, 2000);

echo "\nЗадание 2. Закрытые поля\n";
printf("Сумма зарплат: %d\nСумма возрастов: %d\n", $worker->getSalary() + $colleague->getSalary(), $worker->getAge() + $colleague->getAge());

echo "\nЗадание 3. Проверка возраста\n";
foreach ([0, 101, 100, 1] as $age) {
    $worker->setAge($age);
    printf("Введено %d, записано %d\n", $age, $worker->getAge());
}

echo "\nЗадание 4. Конструктор\n";
printf("%s, возраст %d, зарплата %d\n", $colleague->getName(), $colleague->getAge(), $colleague->getSalary());

echo "\nЗадание 5. Деструктор\n";
unset($worker, $colleague);
