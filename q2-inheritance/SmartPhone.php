<?php
/* 

Name: Banini Augustine Mawuli Davordzie
Student Id: 22439290
Question 2

*/

declare(strict_types=1);

require_once 'ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);

        if ($storageGb <= 0) {
            throw new InvalidArgumentException('Storage must be greater than 0 GB.');
        }
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Storage: {$this->storageGb}GB";
    }
}
