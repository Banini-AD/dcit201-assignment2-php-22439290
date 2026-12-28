<?php
/* 

Name: Banini Augustine Mawuli Davordzie
Student Id: 22439290
Question 4

*/

declare(strict_types=1);

require_once "Exportable.php";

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
