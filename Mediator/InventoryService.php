<?php

namespace App\Mediator;

class InventoryService
{
    public function reserve(object $order): void
    {
        echo "  [Mediator->Inventory] Reserving items for {$order->orderId}\n";
    }

    public function release(object $order): void
    {
        echo "  [Mediator->Inventory] Releasing items for {$order->orderId}\n";
    }
}
