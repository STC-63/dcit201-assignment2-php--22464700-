<?php
// Name: Twum Caleb Samuel
// Student ID: 22464700
// Question: 3

require_once __DIR__ . "/PaymentMethod.php";

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName)
    {
    }

    public function getName(): string
    {
        return "Bank Transfer (" . $this->bankName . ")";
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}