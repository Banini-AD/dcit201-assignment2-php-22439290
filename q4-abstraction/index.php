<?php
/* 

Name: Banini Augustine Mawuli Davordzie
Student Id: 22439290
Question 4

*/

declare(strict_types=1);

require_once "CsvExporter.php";
require_once "MarkdownExporter.php";

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $folder = "output";

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $path = $folder . "/" . $basename . "." . $e->getFileExtension();
    $content = $e->export($rows);

    file_put_contents($path, $content);

    return $path;
}

$studentScores = [
    ["Student" => "Abena", "Subject" => "Mathematics", "Score" => 92],
    ["Student" => "Kofi", "Subject" => "Physics", "Score" => 85],
    ["Student" => "Efua", "Subject" => "Computer Science", "Score" => 96],
];

$csv = new CsvExporter("Student Scores", "2026-12-28");
echo $csv->export($studentScores) . "\n";
$csvPath = saveReport($csv, $studentScores, "student_scores");
echo "Saved to: " . $csvPath . "\n\n";

$markdown = new MarkdownExporter("Student Scores", "2026-12-28");
echo $markdown->export($studentScores) . "\n";
$mdPath = saveReport($markdown, $studentScores, "student_scores");
echo "Saved to: " . $mdPath . "\n\n";

try {
    $report = new ReportExporter("Invalid Report", "2026-12-28");
} catch (Error $e) {
    echo "Caught error: " . $e->getMessage() . "\n";
}
