<?php

namespace App\State;

class CreatedState implements OrderState
{
    public function pay(object $order): void
    {
        echo "  [State] {$order->orderId} paid -> Paid\n";
        $order->setState(new PaidState());
    }

    public function ship(object $order): void
    {
        echo "  [State] X Can't ship an unpaid order\n";
    }

    public function deliver(object $order): void
    {
        echo "  [State] X Can't deliver an unpaid order\n";
    }

    public function cancel(object $order): void
    {
        echo "  [State] {$order->orderId} cancelled -> Cancelled\n";
        $order->setState(new CancelledState());
    }

    public function getName(): string
    {
        return "Created";
    }
}
