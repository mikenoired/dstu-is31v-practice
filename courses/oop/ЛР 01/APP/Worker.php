<?php
declare(strict_types=1);

class Worker
{
    private string $name = '';
    private int $age = 1;
    private int $salary = 0;

    public function __construct(string $name = '', int $age = 1, int $salary = 0)
    {
        $this->setName($name);
        $this->setAge($age);
        $this->setSalary($salary);
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setAge(int $age): void
    {
        if ($this->checkAge($age)) {
            $this->age = $age;
        }
    }

    public function getAge(): int
    {
        return $this->age;
    }

    public function setSalary(int $salary): void
    {
        $this->salary = $salary;
    }

    public function getSalary(): int
    {
        return $this->salary;
    }

    private function checkAge(int $age): bool
    {
        return $age >= 1 && $age <= 100;
    }

    public function __destruct()
    {
        echo "Рабочий {$this->name} уволен.\n";
    }
}
