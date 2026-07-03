<?php

namespace App\Command;

use App\Domain\Order;

class ShipOrderCommand implements OrderCommand
{
    private Order $order;
    private ?string $previousStateName = null;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function execute(): void
    {
        $this->previousStateName = $this->order->getStateName();
        echo "  [Command] Execute ShipOrder -> {$this->order->orderId}\n";
        $this->order->ship();
    }

    public function undo(): void
    {
        echo "  [Command] Undo ShipOrder -> {$this->order->orderId} (would recall shipment)\n";
    }
}
