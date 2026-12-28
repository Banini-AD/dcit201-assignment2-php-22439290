<?php

/* 

Name: Banini Augustine Mawuli Davordzie
Student Id: 22439290
Question 4

*/

declare(strict_types=1);

require_once "ReportExporter.php";

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return "csv";
    }

    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(",", $row);
    }
}
