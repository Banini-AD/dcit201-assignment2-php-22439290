<?php

/* 

Name: Banini Augustine Mawuli Davordzie
Student Id: 22439290
Question 3

*/


declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
