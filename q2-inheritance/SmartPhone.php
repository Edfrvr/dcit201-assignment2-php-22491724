<?php
// Name: Edward Twumasi
// Student ID: 22491724
// Question 2: Inheritance (Campus Shop Products)

declare(strict_types=1);

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ", storage {$this->storageGb}GB";
    }
}
