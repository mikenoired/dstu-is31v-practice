<?php
declare(strict_types=1);

class User
{
    protected string $name = '';
    protected int $age = 1;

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
        if ($age >= 1 && $age <= 100) {
            $this->age = $age;
        }
    }

    public function getAge(): int
    {
        return $this->age;
    }
}
