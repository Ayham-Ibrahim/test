<?
namespace App\Services\Payment;

interface PaymentStrategyInterface
{
    public function pay($amount);
}