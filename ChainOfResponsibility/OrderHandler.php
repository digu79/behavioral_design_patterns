<?php

namespace App\ChainOfResponsibility;

// Chain of Responsibility: Each handler validates and passes to the next
abstract class OrderHandler
{
    private ?OrderHandler $next = null;

    public function setNext(OrderHandler $handler): OrderHandler
    {
        $this->next = $handler;
        return $handler; // enables fluent chaining
    }

    public function handle(object $order): bool
    {
        $result = $this->process($order);
        if (!$result) {
            return false; // stop chain on failure
        }
        if ($this->next) {
            return $this->next->handle($order);
        }
        return true;
    }

    abstract protected function process(object $order): bool;
}
