# Behavioral Design Patterns - Concepts & Code Examples

This document explains the 7 behavioral design patterns implemented in this project, covering the general concept, when to use it, and how it's implemented here with real code from the system.

---

## 1. State Pattern

### Concept

The State pattern lets an object change its behavior when its internal state changes. Instead of large `if/else` or `switch` blocks to handle different states, you encapsulate each state's behavior in its own class. The object delegates actions to the current state, and each state knows which transitions are valid.

### When to Use

- An object has multiple states with different behaviors for the same operations
- State transitions follow specific rules (not every state can reach every other state)
- You want to avoid complex conditional logic tied to state checks

### How It Works Here

The `Order` holds a reference to an `OrderState` interface. When you call `$order->pay()`, it delegates to the current state object:

```php
// State/OrderState.php - The contract
interface OrderState
{
    public function pay(object $order): void;
    public function ship(object $order): void;
    public function deliver(object $order): void;
    public function cancel(object $order): void;
    public function getName(): string;
}
```

Each concrete state defines what transitions are allowed:

```php
// State/PaidState.php - Only ship or cancel are valid from "Paid"
class PaidState implements OrderState
{
    public function pay(object $order): void
    {
        echo "  [State] X Already paid\n";
    }

    public function ship(object $order): void
    {
        echo "  [State] {$order->orderId} shipped -> Shipped\n";
        $order->setState(new ShippedState());
    }

    public function cancel(object $order): void
    {
        echo "  [State] {$order->orderId} cancelled, refund -> Cancelled\n";
        $order->setState(new CancelledState());
    }

    // ...
}
```

The `Order` class delegates all actions to the current state:

```php
// Domain/Order.php - Delegation
public function pay(): void
{
    $this->state->pay($this);
}

public function setState(OrderState $newState): void
{
    $oldName = $this->state->getName();
    $this->state = $newState;
    $this->notify($oldName, $newState->getName());
}
```

### State Machine

```
Created --pay()--> Paid --ship()--> Shipped --deliver()--> Delivered
   |                |                  |
   +--cancel()-->---+---cancel()-->----+--cancel()--> Cancelled
```

---

## 2. Observer Pattern

### Concept

The Observer pattern defines a one-to-many relationship: when one object changes, all dependents are notified automatically. The subject doesn't need to know the specifics of its observers — it just broadcasts events.

### When to Use

- Multiple objects need to react to changes in another object
- You want loose coupling between the event source and event handlers
- The set of listeners may change at runtime (add/remove)

### How It Works Here

Observers implement a simple interface:

```php
// Observer/OrderObserver.php
interface OrderObserver
{
    public function onStateChanged(object $order, string $oldState, string $newState): void;
}
```

Concrete observers decide what to do with the event:

```php
// Observer/EmailNotifier.php
class EmailNotifier implements OrderObserver
{
    public function onStateChanged(object $order, string $oldState, string $newState): void
    {
        echo "  [Observer:Email] Order {$order->orderId}: {$oldState} -> {$newState}\n";
    }
}
```

The `Order` class manages the observer list and fires notifications on state changes:

```php
// Domain/Order.php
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
```

### Usage

```php
$order->addObserver(new EmailNotifier());
$order->addObserver(new SMSNotifier());
$order->pay(); // Both observers fire automatically
```

---

## 3. Chain of Responsibility

### Concept

The Chain of Responsibility passes a request along a chain of handlers. Each handler decides whether to process the request or pass it to the next handler. The client doesn't need to know which handler ultimately processes its request.

### When to Use

- Multiple objects can handle a request, and the handler isn't known in advance
- You want to build a processing pipeline where steps can be added/removed/reordered
- A request should be handled by the first suitable handler (or all of them in sequence)

### How It Works Here

The abstract handler manages the chain linkage:

```php
// ChainOfResponsibility/OrderHandler.php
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
```

Concrete handlers implement the actual validation:

```php
// ChainOfResponsibility/FraudCheckHandler.php
class FraudCheckHandler extends OrderHandler
{
    protected function process(object $order): bool
    {
        if ($order->total > 10000) {
            echo "  [Chain] X Flagged for fraud review!\n";
            return false;
        }
        echo "  [Chain] OK Fraud check passed\n";
        return true;
    }
}
```

### Usage

```php
$stock = new StockCheckHandler();
$payment = new PaymentValidationHandler();
$fraud = new FraudCheckHandler();

// Build chain: Stock -> Payment -> Fraud
$stock->setNext($payment)->setNext($fraud);

$result = $stock->handle($order); // runs all 3 in sequence
```

---

## 4. Command Pattern

### Concept

The Command pattern encapsulates a request as an object, letting you parameterize operations, queue them, log them, and support undo. The invoker doesn't know the receiver or the details of the operation.

### When to Use

- You need undo/redo functionality
- You want to queue or schedule operations
- You want to decouple the object that invokes an operation from the one that performs it
- You need to log or audit operations

### How It Works Here

The command interface:

```php
// Command/OrderCommand.php
interface OrderCommand
{
    public function execute(): void;
    public function undo(): void;
}
```

A concrete command stores context for undo and delegates to the receiver:

```php
// Command/PayOrderCommand.php
class PayOrderCommand implements OrderCommand
{
    private Order $order;
    private ?string $previousStateName = null;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function execute(): void
    {
        $this->previousStateName = $this->order->getStateName();
        echo "  [Command] Execute PayOrder -> {$this->order->orderId}\n";
        $this->order->pay();
    }

    public function undo(): void
    {
        echo "  [Command] Undo PayOrder -> {$this->order->orderId} (would revert to {$this->previousStateName})\n";
    }
}
```

### Usage

```php
$payCmd = new PayOrderCommand($order);
$shipCmd = new ShipOrderCommand($order);

$payCmd->execute();   // saves state, then pays
$shipCmd->execute();  // saves state, then ships
$shipCmd->undo();     // reverts the ship
```

---

## 5. Mediator Pattern

### Concept

The Mediator pattern defines an object that encapsulates how a set of objects interact. Instead of services communicating directly with each other (creating a tangled web of dependencies), they all go through a central mediator that coordinates the workflow.

### When to Use

- Multiple services need to collaborate but shouldn't depend on each other directly
- You want a single place that defines the coordination logic
- Complex workflows with conditional steps, rollbacks, or ordering constraints

### How It Works Here

The mediator holds references to all services and orchestrates the flow:

```php
// Mediator/OrderMediator.php
class OrderMediator
{
    public ?InventoryService $inventory = null;
    public ?PaymentService $payment = null;
    public ?ShippingService $shipping = null;
    public ?NotificationService $notification = null;

    public function coordinate(object $order): bool
    {
        if ($this->inventory) {
            $this->inventory->reserve($order);
        }

        // Rollback inventory if payment fails
        if ($this->payment) {
            if (!$this->payment->charge($order)) {
                if ($this->inventory) {
                    $this->inventory->release($order);
                }
                return false;
            }
        }

        if ($this->shipping) {
            $this->shipping->arrange($order);
        }

        if ($this->notification) {
            $this->notification->confirm($order);
        }

        return true;
    }
}
```

### Usage

```php
$mediator = new OrderMediator();
$mediator->inventory = new InventoryService();
$mediator->payment = new PaymentService();
$mediator->shipping = new ShippingService();
$mediator->notification = new NotificationService();

$mediator->coordinate($order); // orchestrates all services
```

The key benefit: `InventoryService` never imports `PaymentService`. They're decoupled through the mediator.

---

## 6. Template Method Pattern

### Concept

The Template Method defines the skeleton of an algorithm in a base class, letting subclasses override specific steps without changing the overall structure. The base class controls *what* steps run and *in what order*; subclasses control *how* individual steps work.

### When to Use

- Multiple classes share the same algorithm structure but differ in specific steps
- You want to enforce a fixed sequence of operations
- You want to provide hook methods that subclasses can optionally override

### How It Works Here

The abstract processor defines the algorithm skeleton:

```php
// TemplateMethod/OrderProcessor.php
abstract class OrderProcessor
{
    // Template method - fixed algorithm
    public function process(object $order): void
    {
        $this->validate($order);
        $this->applyDiscounts($order);
        $this->processPayment($order);
        $this->arrangeFulfillment($order);
        $this->sendNotification($order);
    }

    // Concrete step (shared by all)
    protected function validate(object $order): void { /* ... */ }

    // Hook with default (subclasses may override)
    protected function sendNotification(object $order): void { /* ... */ }

    // Abstract steps (subclasses must implement)
    abstract protected function applyDiscounts(object $order): void;
    abstract protected function processPayment(object $order): void;
    abstract protected function arrangeFulfillment(object $order): void;
    abstract protected function orderType(): string;
}
```

Subclasses fill in the type-specific details:

```php
// TemplateMethod/PremiumOrderProcessor.php
class PremiumOrderProcessor extends OrderProcessor
{
    protected function applyDiscounts(object $order): void
    {
        $order->total *= 0.90;
        echo "  [Template]   10% premium discount -> $" . number_format($order->total, 2) . "\n";
    }

    protected function processPayment(object $order): void
    {
        echo "  [Template]   Priority payment $" . number_format($order->total, 2) . "\n";
    }

    protected function arrangeFulfillment(object $order): void
    {
        echo "  [Template]   Express shipping + gift wrap\n";
    }

    // Override the hook
    protected function sendNotification(object $order): void
    {
        echo "  [Template]   Premium notification with concierge link\n";
    }

    protected function orderType(): string
    {
        return "Premium";
    }
}
```

### Usage

```php
$processors = [
    new StandardOrderProcessor(),
    new PremiumOrderProcessor(),
    new BulkOrderProcessor(),
];

foreach ($processors as $proc) {
    $proc->process($order); // same skeleton, different step implementations
}
```

---

## 7. Visitor Pattern

### Concept

The Visitor pattern lets you add new operations to existing class hierarchies without modifying those classes. It uses "double dispatch" — the object being visited calls the appropriate visitor method based on its own type, so the visitor can apply type-specific logic without `instanceof` checks.

### When to Use

- You need to perform operations across a class hierarchy without modifying those classes
- The operations change more often than the hierarchy itself
- You want to keep related behavior together (e.g., all report logic in one place)

### How It Works Here

The visitor interface declares a method per type:

```php
// Visitor/OrderVisitor.php
interface OrderVisitor
{
    public function visitStandardOrder(object $order): void;
    public function visitPremiumOrder(object $order): void;
    public function visitBulkOrder(object $order): void;
}
```

Each order subclass implements `accept()` to dispatch to the right method:

```php
// Domain/StandardOrder.php
class StandardOrder extends Order
{
    public function accept(OrderVisitor $visitor): void
    {
        $visitor->visitStandardOrder($this);
    }
}
```

A concrete visitor accumulates results across visits:

```php
// Visitor/RevenueReportVisitor.php
class RevenueReportVisitor implements OrderVisitor
{
    public float $total = 0.0;
    public array $breakdown = [];

    public function visitStandardOrder(object $order): void
    {
        $net = $order->total * 0.95; // 5% platform fee
        $this->total += $net;
        $this->breakdown["Standard"] = ($this->breakdown["Standard"] ?? 0) + $net;
    }

    public function visitPremiumOrder(object $order): void
    {
        $net = $order->total * 0.97; // 3% platform fee
        $this->total += $net;
        $this->breakdown["Premium"] = ($this->breakdown["Premium"] ?? 0) + $net;
    }

    public function visitBulkOrder(object $order): void
    {
        $net = $order->total * 0.93; // 7% platform fee
        $this->total += $net;
        $this->breakdown["Bulk"] = ($this->breakdown["Bulk"] ?? 0) + $net;
    }
}
```

### Usage

```php
$orders = [$standardOrder, $premiumOrder, $bulkOrder];

$revenue = new RevenueReportVisitor();
foreach ($orders as $order) {
    $order->accept($revenue); // double dispatch
}
echo "Total: $" . $revenue->total;
```

---

## Pattern Interactions

These patterns don't exist in isolation. In this system they chain together:

| Trigger Code | Pattern Flow |
|---|---|
| `$order->pay()` | **State** -> **Observer** (state transition fires notifications) |
| `$cmd->execute()` | **Command** -> **State** -> **Observer** (command wraps lifecycle call) |
| `$handler->handle($order)` | **Chain of Responsibility** (standalone validation, read-only) |
| `$mediator->coordinate($order)` | **Mediator** (standalone service orchestration) |
| `$processor->process($order)` | **Template Method** (standalone pipeline with polymorphic steps) |
| `$order->accept($visitor)` | **Visitor** (standalone reporting via double dispatch) |

The `Order` class is the integration hub — it embeds State, Observer, and Visitor directly, while Command, Chain, Mediator, and Template Method operate on it from the outside.
