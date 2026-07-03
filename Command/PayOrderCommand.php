<?php

namespace App\Command;

use App\Domain\Order;

class PayOrderCommand implements OrderCommand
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
        echo "  [Command] Execute PayOrder -> {$this->order->orderId}\n";
        $this->order->pay();
    }

    public function undo(): void
    {
        echo "  [Command] Undo PayOrder -> {$this->order->orderId} (would revert to {$this->previousStateName})\n";
    }
}
