<?php
// Name: Edward Twumasi
// Student ID: 22491724
// Question 3: Polymorphism (Checkout Payment Methods)

declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
