<?

namespace App\Services\Payment;

class StripePayment implements PaymentStrategyInterface
{
    public function pay($amount)
    {
        // Stripe payment logic here
        return "Paid $amount using Stripe.";
    }
}