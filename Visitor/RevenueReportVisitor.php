<?php

namespace App\Visitor;

class RevenueReportVisitor implements OrderVisitor
{
    public float $total = 0.0;
    public array $breakdown = [];

    public function visitStandardOrder(object $order): void
    {
        $net = $order->total * 0.95;
        $this->total += $net;
        $this->breakdown["Standard"] = ($this->breakdown["Standard"] ?? 0) + $net;
        echo "  [Visitor:Revenue] {$order->orderId} (Standard) -> net $" . number_format($net, 2) . "\n";
    }

    public function visitPremiumOrder(object $order): void
    {
        $net = $order->total * 0.97;
        $this->total += $net;
        $this->breakdown["Premium"] = ($this->breakdown["Premium"] ?? 0) + $net;
        echo "  [Visitor:Revenue] {$order->orderId} (Premium)  -> net $" . number_format($net, 2) . "\n";
    }

    public function visitBulkOrder(object $order): void
    {
        $net = $order->total * 0.93;
        $this->total += $net;
        $this->breakdown["Bulk"] = ($this->breakdown["Bulk"] ?? 0) + $net;
        echo "  [Visitor:Revenue] {$order->orderId} (Bulk)     -> net $" . number_format($net, 2) . "\n";
    }
}
