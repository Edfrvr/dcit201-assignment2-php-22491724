<?php
// Name: Edward Twumasi
// Student ID: 22491724
// Question 3: Polymorphism (Checkout Payment Methods)

declare(strict_types=1);

enum Network: string
{
    case MTN = 'MTN';
    case Telecel = 'Telecel';
    case AirtelTigo = 'AirtelTigo';
}
