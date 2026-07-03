<?php

namespace App\ChainOfResponsibility;

class PaymentValidationHandler extends OrderHandler
{
    protected function process(object $order): bool
    {
        echo "  [Chain] Validating payment for {$order->orderId}...\n";
        if ($order->total <= 0) {
            echo "  [Chain] X Invalid total!\n";
            return false;
        }
        echo "  [Chain] OK Payment validation passed\n";
        return true;
    }
}
