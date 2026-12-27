<?php
// Name: Edward Twumasi
// Student ID: 22491724
// Question 2: Inheritance (Campus Shop Products)

declare(strict_types=1);

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ", warranty {$this->warrantyMonths} months";
    }
}
