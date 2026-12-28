<?php
// Name: Twum Caleb Samuel
// Student ID: 22464700
// Question: 2

require_once __DIR__ . "/FoodItem.php";
require_once __DIR__ . "/SmartPhone.php";

$rice = new FoodItem("Jasmine Rice 5kg", 120, "FD-001", "2027-06-30");
$milk = new FoodItem("Fresh Milk 1L", 25, "FD-002", "2026-12-01");
$kettle = new ElectronicItem("Electric Kettle", 150, "EL-001", 12);
$phone = new SmartPhone("Galaxy A15", 2000, "PH-001", 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

$today = "2026-12-28";
echo "Rice expired: " . var_export($rice->isExpired($today), true) . PHP_EOL;
echo "Milk expired: " . var_export($milk->isExpired($today), true) . PHP_EOL;

$phone->applyDiscount(10);
echo "After discount: " . $phone->getSummary() . PHP_EOL;

echo "Is a Product: " . var_export($phone instanceof Product, true) . PHP_EOL;
echo "Parent: " . get_parent_class($phone) . PHP_EOL;
echo "Grandparent: " . get_parent_class(get_parent_class($phone)) . PHP_EOL;