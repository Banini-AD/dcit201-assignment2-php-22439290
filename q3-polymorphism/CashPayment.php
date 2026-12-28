<?php

/* 

Name: Banini Augustine Mawuli Davordzie
Student Id: 22439290
Question 3

*/

declare(strict_types=1);

require_once 'PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}
