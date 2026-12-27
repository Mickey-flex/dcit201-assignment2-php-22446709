<?php

declare(strict_types=1);

// NAME: MICHAEL GYAMENA
// STUDENT ID: 22446709
// QUESTION 3: POLYMORPHISM

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';
require_once 'checkout.php';

// Create one of each payment method
$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$amount = 200.00;
$totalFees = 0.00;

echo "ONLINE CHECKOUT\n";
echo "===============\n\n";

// Process each payment method
foreach ($payments as $payment) {
    echo checkout($payment, $amount) . "\n";

    $totalFees += $payment->getFee($amount);
}

// Display the total fees
echo "\nTOTAL PAYMENT FEES\n";
echo "------------------\n";
echo "GHS " . number_format($totalFees, 2) . "\n";

// Test invalid mobile money number
echo "\nINVALID MOBILE MONEY TEST\n";
echo "-------------------------\n";

try {
    $invalidPayment = new MobileMoney(
        Network::Telecel,
        "12345"
    );

    echo checkout($invalidPayment, $amount) . "\n";
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}