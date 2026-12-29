<?php

declare(strict_types=1);

require_once __DIR__ . '/payments.php';

header('Content-Type: text/plain; charset=utf-8');

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111111234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200.0;
$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

printf("\nTotal of all fees: GHS %.2f\n", $totalFees);

echo "\n-- Invalid mobile money number --\n";
try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $e) {
    echo "Rejected: {$e->getMessage()}\n";
}
