<?php
/* 

Name: Banini Augustine Mawuli Davordzie
Student Id: 22439290
Question 4

*/

declare(strict_types=1);

require_once "ReportExporter.php";

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return "md";
    }

    protected function formatHeader(array $columns): string
    {
        $heading = "# " . $this->title . "\n\n";
        $headerRow = "| " . implode(" | ", $columns) . " |";
        $dashes = array_fill(0, count($columns), "---");
        $separatorRow = "| " . implode(" | ", $dashes) . " |";

        return $heading . $headerRow . "\n" . $separatorRow;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |";
    }
}
