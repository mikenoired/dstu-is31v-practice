<?php
declare(strict_types=1);

final class Product
{
    public function __construct(
        private readonly string $name,
        private readonly float $price,
        private readonly int $quantity,
    ) {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function getCost(): float
    {
        return $this->price * $this->quantity;
    }
}
