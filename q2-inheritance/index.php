<?php

declare(strict_types=1);

require_once 'Product.php';
require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

$today = '2026-12-28';

$milk = new FoodItem('Fresh Milk 1L', 35.00, 'FD-101', '2026-12-20');
$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-15');
$blender = new ElectronicItem('Binatone Blender', 450.00, 'EL-205', 12);
$phone = new SmartPhone('Samsung Galaxy A55', 4800.00, 'EL-310', 24, 128);

echo $milk->getSummary() . "\n";
echo $rice->getSummary() . "\n";
echo $blender->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

echo "Milk expired: ";
var_dump($milk->isExpired($today));

echo "Rice expired: ";
var_dump($rice->isExpired($today));

echo "\n";

$phone->applyDiscount(10);
echo "Phone after 10% discount:\n";
echo $phone->getSummary() . "\n\n";

echo "Is SmartPhone an instance of Product? ";
var_dump($phone instanceof Product);

$parent = get_parent_class($phone);
$grandParent = get_parent_class($parent);

echo "Parent of SmartPhone: " . $parent . "\n";
echo "Parent of " . $parent . ": " . $grandParent . "\n";
