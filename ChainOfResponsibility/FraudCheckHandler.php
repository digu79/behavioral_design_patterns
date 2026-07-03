<?php

namespace App\ChainOfResponsibility;

class FraudCheckHandler extends OrderHandler
{
    protected function process(object $order): bool
    {
        echo "  [Chain] Fraud check for {$order->orderId}...\n";
        if ($order->total > 10000) {
            echo "  [Chain] X Flagged for fraud review!\n";
            return false;
        }
        echo "  [Chain] OK Fraud check passed\n";
        return true;
    }
}
