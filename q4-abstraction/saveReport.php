<?php
// Name: Twum Caleb Samuel
// Student ID: 22464700
// Question: 4

require_once __DIR__ . "/Exportable.php";

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $folder = __DIR__ . "/output";

    if (!is_dir($folder)) {
        mkdir($folder);
    }

    $path = $folder . "/" . $basename . "." . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));

    return $path;
}