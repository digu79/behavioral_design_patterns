<?php

namespace App\Observer;

// Observer Pattern: Subscribers react to order state changes without coupling
interface OrderObserver
{
    public function onStateChanged(object $order, string $oldState, string $newState): void;
}
