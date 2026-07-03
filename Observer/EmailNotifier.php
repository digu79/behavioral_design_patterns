<?php

namespace App\Observer;

class EmailNotifier implements OrderObserver
{
    public function onStateChanged(object $order, string $oldState, string $newState): void
    {
        echo "  [Observer:Email] Order {$order->orderId}: {$oldState} -> {$newState}\n";
    }
}
