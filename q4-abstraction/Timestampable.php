<?php

/* 

Name: Banini Augustine Mawuli Davordzie
Student Id: 22439290
Question 4

*/


declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}
