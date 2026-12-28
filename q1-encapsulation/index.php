<?php
/* 

Name: Banini Augustine Mawuli Davordzie
Student Id: 22439290
Question 1

*/

declare(strict_types=1);

require_once 'StudentRecord.php';

$student = new StudentRecord('10987654', ' Chris ');

echo "ID: " . $student->studentId . "\n";
echo "Name: " . $student->getName() . "\n\n";

var_dump($student->addScore('DCIT 201', 85));
var_dump($student->addScore('DCIT 203', 73));
var_dump($student->addScore('STAT 221', 61));

var_dump($student->addScore('DCIT 205', 105));
var_dump($student->addScore('DCIT 201', 90));
var_dump($student->addScore('dcit 207', 78));

echo "\nAverage: " . $student->getAverage() . "\n";
echo "DCIT 201 Grade: " . $student->getGrade('DCIT 201') . "\n";
echo "DCIT 203 Grade: " . $student->getGrade('DCIT 203') . "\n";
echo "MATH 101 Grade: " . $student->getGrade('MATH 101') . "\n\n";

try {
    $student->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

try {
    echo $student->scores;
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

try {
    $student->studentId = '11111111';
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
