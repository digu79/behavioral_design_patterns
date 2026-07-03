<?php

namespace App\Command;

use App\Domain\Order;

class CancelOrderCommand implements OrderCommand
{
    private Order $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function execute(): void
    {
        echo "  [Command] Execute CancelOrder -> {$this->order->orderId}\n";
        $this->order->cancel();
    }

    public function undo(): void
    {
        echo "  [Command] Undo CancelOrder -> {$this->order->orderId} (would reinstate order)\n";
    }
}
