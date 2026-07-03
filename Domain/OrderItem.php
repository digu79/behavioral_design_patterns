<?php

namespace App\Domain;

class OrderItem
{
    public function __construct(
        public string $name,
        public int $quantity,
        public float $price
    ) {}
}
