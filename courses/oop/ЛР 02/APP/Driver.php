<?php
declare(strict_types=1);

class Driver extends Worker
{
    private int $experience = 0;
    private string $category = 'B';

    public function setExperience(int $experience): void
    {
        $this->experience = $experience;
    }

    public function getExperience(): int
    {
        return $this->experience;
    }

    public function setCategory(string $category): void
    {
        if (!in_array($category, ['A', 'B', 'C'], true)) {
            throw new InvalidArgumentException('Допустимые категории — A, B и C.');
        }

        $this->category = $category;
    }

    public function getCategory(): string
    {
        return $this->category;
    }
}
