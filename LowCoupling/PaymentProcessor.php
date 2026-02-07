<?php

namespace LowCoupling;

interface PaymentProcessor
{
    public function charge(int $amount): void;
}