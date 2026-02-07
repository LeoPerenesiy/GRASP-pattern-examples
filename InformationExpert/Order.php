<?php

namespace InformationExpert;

class Order
{
    /** @var OrderItem[] */
    private array $items = [];

    public function addItem(OrderItem $item): void
    {
        $this->items[] = $item;
    }

    public function getTotal(): float
    {
        $total = 0;

        foreach ($this->items as $item) {
            $total += $item->getSubtotal();
        }

        return $total;
    }
}