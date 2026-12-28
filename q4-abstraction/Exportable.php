<?php
// Name: Twum Caleb Samuel
// Student ID: 22464700
// Question: 4

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}