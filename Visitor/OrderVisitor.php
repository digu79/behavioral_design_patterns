<?php

namespace App\Visitor;

// Visitor Pattern: Add operations across order types without modifying order classes
interface OrderVisitor
{
    public function visitStandardOrder(object $order): void;
    public function visitPremiumOrder(object $order): void;
    public function visitBulkOrder(object $order): void;
}
