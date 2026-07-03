<?php

namespace App\Observer;

class SMSNotifier implements OrderObserver
{
    public function onStateChanged(object $order, string $oldState, string $newState): void
    {
        echo "  [Observer:SMS]   Order {$order->orderId} is now {$newState}\n";
    }
}
