<?php

namespace App\Visitor;

class TaxReportVisitor implements OrderVisitor
{
    public float $totalTax = 0.0;

    public function visitStandardOrder(object $order): void
    {
        $tax = $order->total * 0.08;
        $this->totalTax += $tax;
        echo "  [Visitor:Tax]     {$order->orderId} (Standard) -> tax $" . number_format($tax, 2) . "\n";
    }

    public function visitPremiumOrder(object $order): void
    {
        $tax = $order->total * 0.08;
        $this->totalTax += $tax;
        echo "  [Visitor:Tax]     {$order->orderId} (Premium)  -> tax $" . number_format($tax, 2) . "\n";
    }

    public function visitBulkOrder(object $order): void
    {
        // Bulk orders get a reduced tax rate
        $tax = $order->total * 0.05;
        $this->totalTax += $tax;
        echo "  [Visitor:Tax]     {$order->orderId} (Bulk)     -> tax $" . number_format($tax, 2) . "\n";
    }
}
