<?php

namespace Polymorphism;

use LowCoupling\PaymentProcessor;

class CardPayment implements PaymentProcessor
{

    public function charge(int $amount): void
    {
        echo "Paid {$amount} by card";
    }
}