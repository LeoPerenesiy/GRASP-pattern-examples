<?php

namespace Polymorphism;

interface PaymentMethod
{
    public function pay(float $amount): void;
}
