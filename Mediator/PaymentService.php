<?php

namespace App\Mediator;

class PaymentService
{
    public function charge(object $order): bool
    {
        echo "  [Mediator->Payment]   Charging $" . number_format($order->total, 2) . "\n";
        return true;
    }
}
