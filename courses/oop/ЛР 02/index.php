<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
     header('Content-Type: text/plain; charset=UTF-8');
 }

require __DIR__ . '/APP/User.php';
require __DIR__ . '/APP/Worker.php';
require __DIR__ . '/APP/Student.php';
require __DIR__ . '/APP/Driver.php';

$ivan = new Worker();
$ivan->setName('Иван');
$ivan->setAge(25);
$ivan->setSalary(1000);
$vasya = new Worker();
$vasya->setName('Вася');
$vasya->setAge(26);
$vasya->setSalary(2000);

$student = new Student();
$student->setName('Анна');
$student->setAge(19);
$student->setScholarship(3500);
$student->setCourse(2);

$driver = new Driver();
$driver->setName('Олег');
$driver->setAge(33);
$driver->setSalary(42000);
$driver->setExperience(11);
$driver->setCategory('C');

echo "ЛР № 2. Наследование\n\n";
printf("Сумма зарплат Ивана и Васи: %d\n", $ivan->getSalary() + $vasya->getSalary());
printf("Студент %s, возраст %d, курс %d, стипендия %d\n", $student->getName(), $student->getAge(), $student->getCourse(), $student->getScholarship());
printf("Водитель %s, возраст %d, зарплата %d, стаж %d лет, категория %s\n", $driver->getName(), $driver->getAge(), $driver->getSalary(), $driver->getExperience(), $driver->getCategory());
