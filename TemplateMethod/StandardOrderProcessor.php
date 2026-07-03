<?php

namespace App\TemplateMethod;

class StandardOrderProcessor extends OrderProcessor
{
    protected function applyDiscounts(object $order): void
    {
        $order->total *= 0.98;
        echo "  [Template]   2% discount -> $" . number_format($order->total, 2) . "\n";
    }

    protected function processPayment(object $order): void
    {
        echo "  [Template]   Standard payment $" . number_format($order->total, 2) . "\n";
    }

    protected function arrangeFulfillment(object $order): void
    {
        echo "  [Template]   Standard shipping\n";
    }

    protected function orderType(): string
    {
        return "Standard";
    }
}
