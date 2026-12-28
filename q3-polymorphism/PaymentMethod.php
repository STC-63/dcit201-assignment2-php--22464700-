<?php
// Name: Twum Caleb Samuel
// Student ID: 22464700
// Question: 3

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}