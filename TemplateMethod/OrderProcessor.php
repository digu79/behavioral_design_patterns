<?php

namespace App\TemplateMethod;

// Template Method: Base defines the algorithm skeleton, subclasses fill in specifics
abstract class OrderProcessor
{
    // Template method - defines the processing steps
    public function process(object $order): void
    {
        echo "  [Template] Processing {$this->orderType()} order {$order->orderId}\n";
        $this->validate($order);
        $this->applyDiscounts($order);
        $this->processPayment($order);
        $this->arrangeFulfillment($order);
        $this->sendNotification($order);
        echo "  [Template] OK Order {$order->orderId} complete!\n\n";
    }

    protected function validate(object $order): void
    {
        echo "  [Template]   Validating order...\n";
    }

    // Hook with default behavior - subclasses may override
    protected function sendNotification(object $order): void
    {
        echo "  [Template]   Standard notification sent\n";
    }

    abstract protected function applyDiscounts(object $order): void;
    abstract protected function processPayment(object $order): void;
    abstract protected function arrangeFulfillment(object $order): void;
    abstract protected function orderType(): string;
}
