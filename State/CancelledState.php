<?php

namespace App\State;

class CancelledState implements OrderState
{
    public function pay(object $order): void
    {
        echo "  [State] X Order is cancelled\n";
    }

    public function ship(object $order): void
    {
        echo "  [State] X Order is cancelled\n";
    }

    public function deliver(object $order): void
    {
        echo "  [State] X Order is cancelled\n";
    }

    public function cancel(object $order): void
    {
        echo "  [State] X Already cancelled\n";
    }

    public function getName(): string
    {
        return "Cancelled";
    }
}
