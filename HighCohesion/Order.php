<?php

namespace HighCohesion;

class Order
{
    private array $items = [];

    public function addItem(string $product, int $price): void
    {
        $this->items[] = ['product' => $product, 'price' => $price];
    }

    public function calculateTotal(): int
    {
        return array_sum(array_column($this->items, 'price'));
    }
}