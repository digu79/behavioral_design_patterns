<?php

namespace App\TemplateMethod;

class BulkOrderProcessor extends OrderProcessor
{
    protected function applyDiscounts(object $order): void
    {
        $order->total *= 0.80;
        echo "  [Template]   20% bulk discount -> $" . number_format($order->total, 2) . "\n";
    }

    protected function processPayment(object $order): void
    {
        echo "  [Template]   Invoice payment $" . number_format($order->total, 2) . "\n";
    }

    protected function arrangeFulfillment(object $order): void
    {
        echo "  [Template]   Freight shipping\n";
    }

    protected function orderType(): string
    {
        return "Bulk";
    }
}
