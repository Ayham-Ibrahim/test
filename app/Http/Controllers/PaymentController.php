<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\Payment\PayPalPayment;
use App\Services\Payment\StripePayment;
use App\Services\Payment\PaymentContext;


class PaymentController extends Controller
{

    public function payWithPayPal(Request $amount)
    {
        $paymentContext = new PaymentContext(new PayPalPayment());
        return $paymentContext->executePayment($amount);
    }

    public function payWithStripe($amount)
    {
        $paymentContext = new PaymentContext(new StripePayment());
        return $paymentContext->executePayment($amount);
    }
}