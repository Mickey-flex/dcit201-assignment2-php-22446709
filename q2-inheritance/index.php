<?php

declare(strict_types=1);

// NAME: MICHAEL GYAMENA
// STUDENT ID: 22446709
// QUESTION 2: INHERITANCE

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

$today = date('Y-m-d');

echo "CAMPUS SHOP PRODUCTS\n";
echo "===================\n\n";

// Create two food items
$rice = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2025-10-15"
);

$milk = new FoodItem(
    "Gari",
    25.00,
    "FD-002",
    "2035-06-20"
);

// Create an electronic item
$laptop = new ElectronicItem(
    "HP Laptop",
    4500.00,
    "EL-001",
    24
);

// Create a smartphone
$phone = new SmartPhone(
    "Samsung Galaxy",
    3000.00,
    "SP-001",
    12,
    256
);

// Print product summaries
echo "PRODUCT SUMMARIES\n";
echo "-----------------\n";

echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $laptop->getSummary() . "\n";
echo $phone->getSummary() . "\n";

// Check food expiry dates
echo "\nFOOD EXPIRY CHECK\n";
echo "-----------------\n";

echo "Jasmine Rice expired: ";
echo $rice->isExpired($today) ? "Yes\n" : "No\n";

echo "Gari expired: ";
echo $milk->isExpired($today) ? "Yes\n" : "No\n";

// Apply a discount to the smartphone
echo "\nSMARTPHONE DISCOUNT\n";
echo "-------------------\n";

echo "Before discount:\n";
echo $phone->getSummary() . "\n";

$phone->applyDiscount(10);

echo "After 10% discount:\n";
echo $phone->getSummary() . "\n";

// Test inheritance
echo "\nINHERITANCE CHECK\n";
echo "-----------------\n";

echo "Is SmartPhone a Product? ";
var_dump($phone instanceof Product);

echo "Is SmartPhone an ElectronicItem? ";
var_dump($phone instanceof ElectronicItem);

echo "SmartPhone parent class: ";
echo get_parent_class($phone) . "\n";