<?php

namespace App\Mediator;

class ShippingService
{
    public function arrange(object $order): void
    {
        echo "  [Mediator->Shipping]  Arranging shipment for {$order->orderId}\n";
    }
}
