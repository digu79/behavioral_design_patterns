<?php

namespace App\Domain;

use App\State\OrderState;
use App\State\CreatedState;
use App\Observer\OrderObserver;
use App\Visitor\OrderVisitor;

// Order base class integrates State, Observer, and Visitor patterns
abstract class Order
{
    public string $orderId;
    public array $items;
    public float $total;
    private OrderState $state;
    private array $observers = [];

    public function __construct(string $orderId, array $items)
    {
        $this->orderId = $orderId;
        $this->items = $items;
        $this->total = array_sum(array_map(
            fn(OrderItem $i) => $i->quantity * $i->price,
            $items
        ));
        $this->state = new CreatedState();
    }

    // State delegation
    public function setState(OrderState $newState): void
    {
        $oldName = $this->state->getName();
        $this->state = $newState;
        $this->notify($oldName, $newState->getName());
    }

    public function getStateName(): string
    {
        return $this->state->getName();
    }

    public function pay(): void
    {
        $this->state->pay($this);
    }

    public function ship(): void
    {
        $this->state->ship($this);
    }

    public function deliver(): void
    {
        $this->state->deliver($this);
    }

    public function cancel(): void
    {
        $this->state->cancel($this);
    }

    // Observer management
    public function addObserver(OrderObserver $obs): void
    {
        $this->observers[] = $obs;
    }

    private function notify(string $old, string $new): void
    {
        foreach ($this->observers as $obs) {
            $obs->onStateChanged($this, $old, $new);
        }
    }

    // Visitor double dispatch - subclasses implement this
    abstract public function accept(OrderVisitor $visitor): void;
}
