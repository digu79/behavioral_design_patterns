<?php

namespace App\Observer;

class AnalyticsTracker implements OrderObserver
{
    public function onStateChanged(object $order, string $oldState, string $newState): void
    {
        echo "  [Observer:Stats] {$order->orderId}: {$oldState}->{$newState}\n";
    }
}
