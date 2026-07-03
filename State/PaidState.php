<?php

namespace App\State;

class PaidState implements OrderState
{
    public function pay(object $order): void
    {
        echo "  [State] X Already paid\n";
    }

    public function ship(object $order): void
    {
        echo "  [State] {$order->orderId} shipped -> Shipped\n";
        $order->setState(new ShippedState());
    }

    public function deliver(object $order): void
    {
        echo "  [State] X Must ship before delivering\n";
    }

    public function cancel(object $order): void
    {
        echo "  [State] {$order->orderId} cancelled, refund -> Cancelled\n";
        $order->setState(new CancelledState());
    }

    public function getName(): string
    {
        return "Paid";
    }
}
