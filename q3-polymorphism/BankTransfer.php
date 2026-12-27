<?php
// Name: Edward Twumasi
// Student ID: 22491724
// Question 3: Polymorphism (Checkout Payment Methods)

declare(strict_types=1);

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName) {}

    public function getName(): string
    {
        return "Bank Transfer ({$this->bankName})";
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}
