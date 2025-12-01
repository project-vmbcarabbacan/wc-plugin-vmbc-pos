<?php

namespace VMBCPOS\Domain\Repositories;

use VMBCPOS\Domain\Entities\Order;

interface OrderRepositoryInterface
{
    public function save(Order $order);
}
