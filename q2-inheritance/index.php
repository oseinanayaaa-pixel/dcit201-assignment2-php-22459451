<?php
require 'Product.php';
require 'FoodItem.php';
require 'ElectronicItem.php';
require 'SmartPhone.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-08-30');
$milk = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2026-11-15');
$kettle = new ElectronicItem('Electric Kettle', 180, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2000, 'PH-001', 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

$today = date('Y-m-d');
foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . ($food->isExpired($today) ? " is expired\n" : " is not expired\n");
}

$phone->applyDiscount(10);
echo "After discount: {$phone->getSummary()}\n";

var_dump($phone instanceof Product);
echo get_parent_class($phone) . "\n";                    // ElectronicItem
echo get_parent_class(get_parent_class($phone)) . "\n";  // Product
