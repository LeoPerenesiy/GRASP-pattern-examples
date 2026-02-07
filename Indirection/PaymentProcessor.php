<?php

namespace Indirection;

class PaymentProcessor
{
    public function process($amount): void
    {
        // Here we could switch between Stripe, PayPal, etc.
        echo "Processing payment of $amount\n";
    }
}