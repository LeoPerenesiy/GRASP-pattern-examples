<?php

namespace Creator;

use Creator\OrderItem;

class Order
{
    private array $items = [];

    public function addItem(string $product, int $quantity): void
    {
        // ✅ GRASP Creator
        $this->items[] = new OrderItem($product, $quantity);
    }
}