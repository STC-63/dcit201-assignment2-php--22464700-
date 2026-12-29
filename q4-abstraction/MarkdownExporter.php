<?php
// Name: Twum Caleb Samuel
// Student ID: 22464700
// Question: 4

require_once __DIR__ . "/ReportExporter.php";

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $heading = "# " . $this->title . PHP_EOL . PHP_EOL;
        $names = "| " . implode(" | ", $columns) . " |" . PHP_EOL;
        $divider = "|" . str_repeat(" --- |", count($columns));

        return $heading . $names . $divider;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |";
    }

    protected function formatFooter(int $count): string
    {
        return PHP_EOL . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}