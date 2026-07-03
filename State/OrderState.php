<?php

namespace App\State;

// State Pattern: Each state defines what transitions are valid for an order
interface OrderState
{
    public function pay(object $order): void;
    public function ship(object $order): void;
    public function deliver(object $order): void;
    public function cancel(object $order): void;
    public function getName(): string;
}
