<?php

namespace App\Domain;

use App\Visitor\OrderVisitor;

class StandardOrder extends Order
{
    public function accept(OrderVisitor $visitor): void
    {
        $visitor->visitStandardOrder($this);
    }
}
