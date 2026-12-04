<?php
declare(strict_types=1);

class Worker extends User
{
    private int $salary = 0;

    public function setSalary(int $salary): void
    {
        $this->salary = $salary;
    }

    public function getSalary(): int
    {
        return $this->salary;
    }
}
