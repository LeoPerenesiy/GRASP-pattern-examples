<?php

namespace Indirection;

class PaymentService
{
    private PaymentProcessor $processor;

    public function __construct(PaymentProcessor $processor)
    {
        $this->processor = $processor;
    }

    public function pay(int $amount): void
    {
        $this->processor->process($amount);
    }
}
