<?php

/* 

Name: Banini Augustine Mawuli Davordzie
Student Id: 22439290
Question 3

*/


declare(strict_types=1);

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';
require_once 'checkout.php';

$paymentMethods = [
    new MobileMoney(Network::MTN, '0244123456'),
    new CardPayment('4111222233334444'),
    new CashPayment(),
    new BankTransfer('GCB'),
];

$amount = 200.00;
$totalFees = 0.0;

foreach ($paymentMethods as $method) {
    echo checkout($method, $amount) . PHP_EOL;
    $totalFees += $method->getFee($amount);
}

echo sprintf("Total Fees: GHS %.2f", $totalFees) . PHP_EOL;

try {
    $invalidMomo = new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
}
