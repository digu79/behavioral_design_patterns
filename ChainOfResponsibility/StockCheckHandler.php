<?php

namespace App\ChainOfResponsibility;

class StockCheckHandler extends OrderHandler
{
    protected function process(object $order): bool
    {
        echo "  [Chain] Checking stock for {$order->orderId}...\n";
        foreach ($order->items as $item) {
            if ($item->quantity > 100) {
                echo "  [Chain] X {$item->name} out of stock!\n";
                return false;
            }
        }
        echo "  [Chain] OK All items in stock\n";
        return true;
    }
}
