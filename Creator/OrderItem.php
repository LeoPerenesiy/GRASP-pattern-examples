<?php

namespace Creator;

class OrderItem
{
    public function __construct(public string $product, public int $quantity)
    {}
}