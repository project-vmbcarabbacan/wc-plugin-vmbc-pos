<?php

namespace VMBCPOS\Application\DTOs;

class CreateOrderDTO
{
    public int $cashierId;
    public array $items; // each: productId, sku, name, price, qty
    public bool $createWC;

    public function __construct(int $cashierId, array $items, bool $createWC = false)
    {
        $this->cashierId = $cashierId;
        $this->items = $items;
        $this->createWC = $createWC;
    }
}
