<?php
/* 

Name: Banini Augustine Mawuli Davordzie
Student Id: 22439290
Question 3

*/

declare(strict_types=1);

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Method: %s | Amount: GHS %.2f | Fee: GHS %.2f | Total: GHS %.2f",
        $method->getName(),
        $amount,
        $fee,
        $total
    );
}
