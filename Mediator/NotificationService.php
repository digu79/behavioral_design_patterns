<?php

namespace App\Mediator;

class NotificationService
{
    public function confirm(object $order): void
    {
        echo "  [Mediator->Notify]    Confirmation for {$order->orderId}\n";
    }
}
