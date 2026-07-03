<?php

namespace App\State;

class ShippedState implements OrderState
{
    public function pay(object $order): void
    {
        echo "  [State] X Already paid\n";
    }

    public function ship(object $order): void
    {
        echo "  [State] X Already shipped\n";
    }

    public function deliver(object $order): void
    {
        echo "  [State] {$order->orderId} delivered -> Delivered\n";
        $order->setState(new DeliveredState());
    }

    public function cancel(object $order): void
    {
        echo "  [State] {$order->orderId} cancelled, return -> Cancelled\n";
        $order->setState(new CancelledState());
    }

    public function getName(): string
    {
        return "Shipped";
    }
}
