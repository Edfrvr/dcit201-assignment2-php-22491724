<?php
// Name: Edward Twumasi
// Student ID: 22491724
// Question 2: Inheritance (Campus Shop Products)

declare(strict_types=1);

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {}

    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        $price = number_format($this->price, 2);
        return "{$this->name} ({$this->sku}) - GHS $price";
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException('Discount must be between 0 and 100.');
        }

        $this->price = $this->price - ($this->price * $percent / 100);
    }
}
