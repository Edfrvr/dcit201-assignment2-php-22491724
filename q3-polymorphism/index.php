<?php
// Name: Edward Twumasi
// Student ID: 22491724
// Question 3: Polymorphism (Checkout Payment Methods)

declare(strict_types=1);

require 'Network.php';
require 'PaymentMethod.php';
require 'MobileMoney.php';
require 'CardPayment.php';
require 'CashPayment.php';
require 'BankTransfer.php';
require 'checkout.php';

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111111234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200;
$totalFees = 0;

print "Checkout\n";
foreach ($methods as $method) {
    print checkout($method, $amount) . "\n";
    $totalFees = $totalFees + $method->getFee($amount);
}

print "\nTotal of all fees: GHS " . number_format($totalFees, 2) . "\n";

print "\nInvalid mobile money numbers\n";
try {
    $short = new MobileMoney(Network::Telecel, '02012345');
} catch (InvalidArgumentException $e) {
    print "Too short: {$e->getMessage()}\n";
}

try {
    $wrongStart = new MobileMoney(Network::AirtelTigo, '2712345678');
} catch (InvalidArgumentException $e) {
    print "Does not start with 0: {$e->getMessage()}\n";
}
