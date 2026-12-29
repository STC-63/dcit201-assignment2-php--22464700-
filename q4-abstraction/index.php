<?php
// Name: Twum Caleb Samuel
// Student ID: 22464700
// Question: 4

require_once __DIR__ . "/CsvExporter.php";
require_once __DIR__ . "/MarkdownExporter.php";
require_once __DIR__ . "/saveReport.php";

$rows = [
    ["Name" => "Ama Mensah", "Student ID" => "22464701", "Score" => 85],
    ["Name" => "Kofi Boateng", "Student ID" => "22464702", "Score" => 72],
    ["Name" => "Esi Owusu", "Student ID" => "22464703", "Score" => 64]
];

$csv = new CsvExporter("Lab Scores", "2026-12-29");
$markdown = new MarkdownExporter("Lab Scores", "2026-12-29");

echo $csv->export($rows) . PHP_EOL;
echo $markdown->export($rows) . PHP_EOL;

echo "Saved: " . saveReport($csv, $rows, "lab-scores") . PHP_EOL;
echo "Saved: " . saveReport($markdown, $rows, "lab-scores") . PHP_EOL;

try {
    new ReportExporter("Test", "2026-12-29");
} catch (Error $e) {
    echo "Caught: " . $e->getMessage() . PHP_EOL;
}