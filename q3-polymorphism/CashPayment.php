<?php
// Name: Twum Caleb Samuel
// Student ID: 22464700
// Question: 3

require_once __DIR__ . "/PaymentMethod.php";

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash";
    }

    public function getFee(float $amount): float
    {
        return 0;
    }
}