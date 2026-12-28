<?php
/* 

Name: Banini Augustine Mawuli Davordzie
Student Id: 22439290
Question 1

*/

declare(strict_types=1);

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (strlen($studentId) !== 8 || !ctype_digit($studentId)) {
            throw new InvalidArgumentException('Student ID must be exactly 8 digits.');
        }

        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $trimmedName = trim($name);

        if ($trimmedName === '') {
            throw new InvalidArgumentException('Name cannot be empty.');
        }

        $this->name = $trimmedName;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (!$this->isValidCourseCode($courseCode)) {
            return false;
        }

        if ($score < 0.0 || $score > 100.0) {
            return false;
        }

        if (array_key_exists($courseCode, $this->scores)) {
            return false;
        }

        $this->scores[$courseCode] = $score;
        return true;
    }

    private function isValidCourseCode(string $code): bool
    {
        if (strlen($code) !== 8) {
            return false;
        }

        $prefix = substr($code, 0, 4);
        $space  = $code[4];
        $digits = substr($code, 5, 3);

        return ctype_upper($prefix) && $space === ' ' && ctype_digit($digits);
    }

    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        $count = $this->getCourseCount();

        if ($count === 0) {
            return 0.0;
        }

        $sum = array_sum($this->scores);
        return round($sum / $count, 2);
    }

    public function getGrade(string $courseCode): string
    {
        if (!array_key_exists($courseCode, $this->scores)) {
            return 'N/A';
        }

        $score = $this->scores[$courseCode];

        return match (true) {$score >= 80.0 => 'A',
            $score >= 75.0 => 'B+',
            $score >= 70.0 => 'B',
            $score >= 65.0 => 'C+',
            $score >= 60.0 => 'C',
            $score >= 55.0 => 'D+',
            $score >= 50.0 => 'D',
            $score >= 45.0 => 'E',
            default        => 'F',
        };
    }
}
