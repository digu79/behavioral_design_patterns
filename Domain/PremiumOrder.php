<?php

namespace App\Domain;

use App\Visitor\OrderVisitor;

class PremiumOrder extends Order
{
    public function accept(OrderVisitor $visitor): void
    {
        $visitor->visitPremiumOrder($this);
    }
}
