<?php
/* 

Name: Banini Augustine Mawuli Davordzie
Student Id: 22439290
Question 3

*/

declare(strict_types=1);

require_once 'PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    public function __construct(
        private string $cardNumber
    ) {
    }

    public function getName(): string
    {
        $lastFour = substr($this->cardNumber, -4);
        return 'Card ending in ' . $lastFour;
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}
