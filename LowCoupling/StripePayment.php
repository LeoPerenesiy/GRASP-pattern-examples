<?php

namespace LowCoupling;

class StripePayment implements PaymentProcessor
{

    public function charge(int $amount): void
    {
        echo "Charged {$amount} via Stripe";
    }
}