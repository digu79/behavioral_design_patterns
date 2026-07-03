<?php

namespace App\TemplateMethod;

class PremiumOrderProcessor extends OrderProcessor
{
    protected function applyDiscounts(object $order): void
    {
        $order->total *= 0.90;
        echo "  [Template]   10% premium discount -> $" . number_format($order->total, 2) . "\n";
    }

    protected function processPayment(object $order): void
    {
        echo "  [Template]   Priority payment $" . number_format($order->total, 2) . "\n";
    }

    protected function arrangeFulfillment(object $order): void
    {
        echo "  [Template]   Express shipping + gift wrap\n";
    }

    protected function orderType(): string
    {
        return "Premium";
    }

    // Override the hook
    protected function sendNotification(object $order): void
    {
        echo "  [Template]   Premium notification with concierge link\n";
    }
}
