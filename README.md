# E-Commerce Order System - Behavioral Design Patterns (PHP)

A working implementation of 7 behavioral design patterns in one cohesive e-commerce order processing system.

## How to Run

```bash
php index.php
```

Requires PHP 8.1+.

## Patterns Implemented

| # | Pattern | Folder | Purpose |
|---|---------|--------|---------|
| 1 | Chain of Responsibility | `ChainOfResponsibility/` | Sequential validation (stock, payment, fraud) |
| 2 | State | `State/` | Order lifecycle (Created -> Paid -> Shipped -> Delivered/Cancelled) |
| 3 | Observer | `Observer/` | Notify email/SMS/analytics on state changes |
| 4 | Command | `Command/` | Encapsulate order actions for execute/undo |
| 5 | Mediator | `Mediator/` | Coordinate inventory, payment, shipping, notifications |
| 6 | Template Method | `TemplateMethod/` | Standard/Premium/Bulk processing with shared algorithm |
| 7 | Visitor | `Visitor/` | Generate revenue/tax reports across order types |

## Folder Structure

```
dp1-php/
├── index.php                        # Main demo entry point
├── Domain/                          # Core domain objects
│   ├── OrderItem.php
│   ├── Order.php                    # Abstract base (State + Observer + Visitor)
│   ├── StandardOrder.php
│   ├── PremiumOrder.php
│   └── BulkOrder.php
├── ChainOfResponsibility/           # Pattern 1
│   ├── OrderHandler.php             # Abstract handler base
│   ├── StockCheckHandler.php
│   ├── PaymentValidationHandler.php
│   └── FraudCheckHandler.php
├── State/                           # Pattern 2
│   ├── OrderState.php               # Interface
│   ├── CreatedState.php
│   ├── PaidState.php
│   ├── ShippedState.php
│   ├── DeliveredState.php
│   └── CancelledState.php
├── Observer/                        # Pattern 3
│   ├── OrderObserver.php            # Interface
│   ├── EmailNotifier.php
│   ├── SMSNotifier.php
│   └── AnalyticsTracker.php
├── Command/                         # Pattern 4
│   ├── OrderCommand.php             # Interface
│   ├── PayOrderCommand.php
│   ├── ShipOrderCommand.php
│   └── CancelOrderCommand.php
├── Mediator/                        # Pattern 5
│   ├── OrderMediator.php
│   ├── InventoryService.php
│   ├── PaymentService.php
│   ├── ShippingService.php
│   └── NotificationService.php
├── TemplateMethod/                  # Pattern 6
│   ├── OrderProcessor.php           # Abstract base
│   ├── StandardOrderProcessor.php
│   ├── PremiumOrderProcessor.php
│   └── BulkOrderProcessor.php
└── Visitor/                         # Pattern 7
    ├── OrderVisitor.php             # Interface
    ├── RevenueReportVisitor.php
    └── TaxReportVisitor.php
```

## Key Design Decisions

- **Interfaces** for pure contracts (Observer, Command, Visitor, State)
- **Abstract classes** where base logic is shared (OrderHandler, OrderProcessor, Order)
- **No external dependencies** - pure PHP, no Composer required
- **PSR-4 namespaces** for clean organization (`App\State`, `App\Observer`, etc.)
- **Simple require_once** in index.php for maximum portability
