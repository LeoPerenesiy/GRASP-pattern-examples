<?php

namespace LowCoupling;

class OrderService
{
    private $paymentProcessor;

    public function __construct(private PaymentProcessor $processor)
    {}

    public function pay(float $amount): void
    {
        $this->paymentProcessor->charge($amount);
    }
}