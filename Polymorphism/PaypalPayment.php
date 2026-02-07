<?php

namespace Polymorphism;

use LowCoupling\PaymentProcessor;

class PaypalPayment implements PaymentProcessor
{

    public function charge(int $amount): void
    {
        echo "Paid {$amount} via Paypal";
    }
}