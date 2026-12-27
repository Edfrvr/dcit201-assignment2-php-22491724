<?php
// Name: Edward Twumasi
// Student ID: 22491724
// Question 2: Inheritance (Campus Shop Products)

declare(strict_types=1);

require 'Product.php';
require 'FoodItem.php';
require 'ElectronicItem.php';
require 'SmartPhone.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25.5, 'FD-002', '2026-12-01');
$kettle = new ElectronicItem('Electric Kettle', 180, 'EL-001', 12);
$phone = new SmartPhone('Samsung Galaxy A16', 2500, 'SP-001', 24, 128);

print "Summaries\n";
print $rice->getSummary() . "\n";
print $milk->getSummary() . "\n";
print $kettle->getSummary() . "\n";
print $phone->getSummary() . "\n";

print "\nInherited methods\n";
print "Phone SKU: {$phone->getSku()}\n";
print "Phone price: {$phone->getPrice()}\n";

$today = '2026-12-27';
print "\nExpired on $today?\n";
print "Rice: ";
var_dump($rice->isExpired($today));
print "Milk: ";
var_dump($milk->isExpired($today));

print "\nPhone after a 10% discount\n";
$phone->applyDiscount(10);
print $phone->getSummary() . "\n";

print "\nDiscount above 100\n";
try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    print "Rejected: {$e->getMessage()}\n";
}

print "\nIs the phone a Product?\n";
print "SmartPhone object instanceof Product: ";
var_dump($phone instanceof Product);
print "Kettle instanceof SmartPhone: ";
var_dump($kettle instanceof SmartPhone);
print "Parent of SmartPhone: " . get_parent_class($phone) . "\n";
print "Parent of ElectronicItem: " . get_parent_class($kettle) . "\n";
