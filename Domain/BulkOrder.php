<?php

namespace App\Domain;

use App\Visitor\OrderVisitor;

class BulkOrder extends Order
{
    public function accept(OrderVisitor $visitor): void
    {
        $visitor->visitBulkOrder($this);
    }
}
