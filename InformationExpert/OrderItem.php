<?php

namespace InformationExpert;

class OrderItem
{
    public function __construct(
        private float $price,
        private int $quantity
    ) {}

    public function getSubtotal(): float
    {
        return $this->price * $this->quantity;
    }
}