<?php

namespace App\Mediator;

// Mediator Pattern: Centralizes inter-service communication
class OrderMediator
{
    public ?InventoryService $inventory = null;
    public ?PaymentService $payment = null;
    public ?ShippingService $shipping = null;
    public ?NotificationService $notification = null;

    public function coordinate(object $order): bool
    {
        echo "  [Mediator] Coordinating full processing for {$order->orderId}\n";

        if ($this->inventory) {
            $this->inventory->reserve($order);
        }

        // Rollback inventory if payment fails
        if ($this->payment) {
            if (!$this->payment->charge($order)) {
                if ($this->inventory) {
                    $this->inventory->release($order);
                }
                return false;
            }
        }

        if ($this->shipping) {
            $this->shipping->arrange($order);
        }

        if ($this->notification) {
            $this->notification->confirm($order);
        }

        return true;
    }
}
