<?php

declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

header('Content-Type: text/plain; charset=utf-8');

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-08-31');
$milk = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2026-11-30');
$kettle = new ElectronicItem('Electric Kettle', 180, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2200, 'EL-002', 24, 128);

echo "-- Summaries --\n";
foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

$today = date('Y-m-d');
echo "\n-- Expiry check on $today --\n";
foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . ': ' . ($food->isExpired($today) ? 'expired' : 'not expired') . "\n";
}

echo "\n-- Phone after 10% discount --\n";
$phone->applyDiscount(10);
echo $phone->getSummary() . "\n";

echo "\n-- Is a SmartPhone a Product? --\n";
echo 'instanceof Product: ' . ($phone instanceof Product ? 'yes' : 'no') . "\n";
$parent = get_parent_class($phone);
echo "Parent of SmartPhone: $parent\n";
echo 'Parent of ' . $parent . ': ' . get_parent_class($parent) . "\n";
