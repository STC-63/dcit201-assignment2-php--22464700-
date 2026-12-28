<?php
// Name: Twum Caleb Samuel
// Student ID: 22464700
// Question: 4

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}