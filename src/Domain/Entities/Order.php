<?php

namespace VMBCPOS\Domain\Entities;

class Order
{
    public ?int $id;
    public int $cashierId;
    public array $items;
    public float $total;
    public string $createdAt;

    public function __construct(int $cashierId, array $items, float $total, ?int $id = null)
    {
        $this->id = $id;
        $this->cashierId = $cashierId;
        $this->items = $items;
        $this->total = $total;
        $this->createdAt = date('c');
    }
}
