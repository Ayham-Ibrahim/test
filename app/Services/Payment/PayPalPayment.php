<?php

namespace App\Services\Payment;

class PayPalPayment implements PaymentStrategyInterface
{
    public function pay($amount)
    {
        // PayPal payment logic here
        return "Paid $amount using PayPal.";
    }
}