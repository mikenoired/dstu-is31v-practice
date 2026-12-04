<?php
declare(strict_types=1);

final class Cart
{
    /** @var list<Product> */
    private array $products = [];

    public function add(Product $product): void
    {
        $this->products[] = $product;
    }

    public function remove(string $name): void
    {
        $this->products = array_values(array_filter(
            $this->products,
            static fn (Product $product): bool => $product->getName() !== $name,
        ));
    }

    public function getTotalCost(): float
    {
        $total = 0.0;
        foreach ($this->products as $product) {
            $total += $product->getCost();
        }

        return $total;
    }

    public function getTotalQuantity(): int
    {
        $total = 0;
        foreach ($this->products as $product) {
            $total += $product->getQuantity();
        }

        return $total;
    }
}
