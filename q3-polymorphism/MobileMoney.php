<?php
/* 

Name: Banini Augustine Mawuli Davordzie
Student Id: 22439290
Question 3

*/
declare(strict_types=1);

require_once 'PaymentMethod.php';

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (strlen($phone) !== 10 || !str_starts_with($phone, '0') || !ctype_digit($phone)) {
            throw new InvalidArgumentException('Phone number must be 10 digits starting with 0.');
        }
    }

    public function getName(): string
    {
        return $this->network->value . ' Mobile Money (' . $this->phone . ')';
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}
