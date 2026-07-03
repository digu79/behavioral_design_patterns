<?php

namespace App\State;

class DeliveredState implements OrderState
{
    public function pay(object $order): void
    {
        echo "  [State] X Already paid\n";
    }

    public function ship(object $order): void
    {
        echo "  [State] X Already delivered\n";
    }

    public function deliver(object $order): void
    {
        echo "  [State] X Already delivered\n";
    }

    public function cancel(object $order): void
    {
        echo "  [State] {$order->orderId} return initiated -> Cancelled\n";
        $order->setState(new CancelledState());
    }

    public function getName(): string
    {
        return "Delivered";
    }
}
