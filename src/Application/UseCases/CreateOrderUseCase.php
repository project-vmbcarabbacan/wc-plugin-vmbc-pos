<?php

namespace VMBCPOS\Application\UseCases;

use VMBCPOS\Domain\Entities\Order;
use VMBCPOS\Application\DTOs\CreateOrderDTO;

class CreateOrderUseCase
{
    public function __construct(public $pos) {}

    public function execute(CreateOrderDTO $dto)
    {
        $total = 0.0;
        foreach ($dto->items as $item) {
            $total += ((float) $item['price'] * (int) $item['qty']);
        }

        $order = new Order(
            cashierId: $dto->cashierId,
            items: $dto->items,
            total: $total
        );

        return $this->pos->order($order);
    }
}
