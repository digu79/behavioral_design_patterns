<?php

/**
 * E-Commerce Order System - 7 Behavioral Design Patterns in PHP
 *
 * Run: php index.php
 */

// --- Autoload all classes (simple require_once approach) ---
require_once __DIR__ . '/State/OrderState.php';
require_once __DIR__ . '/State/CreatedState.php';
require_once __DIR__ . '/State/PaidState.php';
require_once __DIR__ . '/State/ShippedState.php';
require_once __DIR__ . '/State/DeliveredState.php';
require_once __DIR__ . '/State/CancelledState.php';

require_once __DIR__ . '/Observer/OrderObserver.php';
require_once __DIR__ . '/Observer/EmailNotifier.php';
require_once __DIR__ . '/Observer/SMSNotifier.php';
require_once __DIR__ . '/Observer/AnalyticsTracker.php';

require_once __DIR__ . '/Visitor/OrderVisitor.php';
require_once __DIR__ . '/Visitor/RevenueReportVisitor.php';
require_once __DIR__ . '/Visitor/TaxReportVisitor.php';

require_once __DIR__ . '/Domain/OrderItem.php';
require_once __DIR__ . '/Domain/Order.php';
require_once __DIR__ . '/Domain/StandardOrder.php';
require_once __DIR__ . '/Domain/PremiumOrder.php';
require_once __DIR__ . '/Domain/BulkOrder.php';

require_once __DIR__ . '/ChainOfResponsibility/OrderHandler.php';
require_once __DIR__ . '/ChainOfResponsibility/StockCheckHandler.php';
require_once __DIR__ . '/ChainOfResponsibility/PaymentValidationHandler.php';
require_once __DIR__ . '/ChainOfResponsibility/FraudCheckHandler.php';

require_once __DIR__ . '/Command/OrderCommand.php';
require_once __DIR__ . '/Command/PayOrderCommand.php';
require_once __DIR__ . '/Command/ShipOrderCommand.php';
require_once __DIR__ . '/Command/CancelOrderCommand.php';

require_once __DIR__ . '/Mediator/InventoryService.php';
require_once __DIR__ . '/Mediator/PaymentService.php';
require_once __DIR__ . '/Mediator/ShippingService.php';
require_once __DIR__ . '/Mediator/NotificationService.php';
require_once __DIR__ . '/Mediator/OrderMediator.php';

require_once __DIR__ . '/TemplateMethod/OrderProcessor.php';
require_once __DIR__ . '/TemplateMethod/StandardOrderProcessor.php';
require_once __DIR__ . '/TemplateMethod/PremiumOrderProcessor.php';
require_once __DIR__ . '/TemplateMethod/BulkOrderProcessor.php';

use App\Domain\OrderItem;
use App\Domain\StandardOrder;
use App\Domain\PremiumOrder;
use App\Domain\BulkOrder;
use App\ChainOfResponsibility\StockCheckHandler;
use App\ChainOfResponsibility\PaymentValidationHandler;
use App\ChainOfResponsibility\FraudCheckHandler;
use App\Observer\EmailNotifier;
use App\Observer\SMSNotifier;
use App\Observer\AnalyticsTracker;
use App\Command\PayOrderCommand;
use App\Command\ShipOrderCommand;
use App\Mediator\OrderMediator;
use App\Mediator\InventoryService;
use App\Mediator\PaymentService;
use App\Mediator\ShippingService;
use App\Mediator\NotificationService;
use App\TemplateMethod\StandardOrderProcessor;
use App\TemplateMethod\PremiumOrderProcessor;
use App\TemplateMethod\BulkOrderProcessor;
use App\Visitor\RevenueReportVisitor;
use App\Visitor\TaxReportVisitor;

// ============================================================
echo str_repeat("=", 65) . "\n";
echo "  E-Commerce Order System - 7 Behavioral Patterns in Action\n";
echo str_repeat("=", 65) . "\n";

// -- Create orders --
$o1 = new StandardOrder("ORD-001", [
    new OrderItem("Laptop", 2, 999.99),
    new OrderItem("Mouse", 2, 29.99),
]);
$o2 = new PremiumOrder("ORD-002", [new OrderItem("Phone", 1, 899.99)]);
$o3 = new BulkOrder("ORD-003", [new OrderItem("Cable", 50, 9.99)]);

// ============================================================
// PATTERN 1: OBSERVER - attach listeners
// ============================================================
echo "\n--- OBSERVER: Attach listeners ---\n";
$o1->addObserver(new EmailNotifier());
$o1->addObserver(new SMSNotifier());
$o1->addObserver(new AnalyticsTracker());

// ============================================================
// PATTERN 2: STATE - lifecycle transitions
// ============================================================
echo "\n--- STATE: Order lifecycle ---\n";
$o1->ship();       // X Can't ship unpaid
$o1->pay();        // Created -> Paid (observers fire)
$o1->ship();       // Paid -> Shipped (observers fire)
$o1->deliver();    // Shipped -> Delivered (observers fire)

// ============================================================
// PATTERN 3: CHAIN OF RESPONSIBILITY - validation
// ============================================================
echo "\n--- CHAIN OF RESPONSIBILITY: Validate orders ---\n";
$stock = new StockCheckHandler();
$payment = new PaymentValidationHandler();
$fraud = new FraudCheckHandler();
$stock->setNext($payment)->setNext($fraud);

$result = $stock->handle($o1);
echo "  ORD-001 validation: " . ($result ? "PASSED" : "FAILED") . "\n";

$o1->total = 15000; // artificially inflate to trigger fraud
$result = $stock->handle($o1);
echo "  ORD-001 (inflated) validation: " . ($result ? "PASSED" : "FAILED") . "\n";

// Restore original total
$o1->total = array_sum(array_map(
    fn($i) => $i->quantity * $i->price,
    $o1->items
));

// ============================================================
// PATTERN 4: COMMAND - encapsulate + undo
// ============================================================
echo "\n--- COMMAND: Execute & undo operations ---\n";
$o2->addObserver(new EmailNotifier());
$o2->addObserver(new AnalyticsTracker());

$payCmd = new PayOrderCommand($o2);
$shipCmd = new ShipOrderCommand($o2);

$payCmd->execute();    // observers fire
$shipCmd->execute();   // observers fire
$shipCmd->undo();      // undo last command

// ============================================================
// PATTERN 5: MEDIATOR - coordinate services
// ============================================================
echo "\n--- MEDIATOR: Coordinate order services ---\n";
$mediator = new OrderMediator();
$mediator->inventory = new InventoryService();
$mediator->payment = new PaymentService();
$mediator->shipping = new ShippingService();
$mediator->notification = new NotificationService();

$mediator->coordinate($o3);

// ============================================================
// PATTERN 6: TEMPLATE METHOD - type-specific processing
// ============================================================
echo "\n--- TEMPLATE METHOD: Process by type ---\n";

$o1Fresh = new StandardOrder("ORD-101", [new OrderItem("Laptop", 1, 999.99)]);
$o2Fresh = new PremiumOrder("ORD-102", [new OrderItem("Phone", 1, 899.99)]);
$o3Fresh = new BulkOrder("ORD-103", [new OrderItem("Cable", 50, 9.99)]);

$processors = [
    new StandardOrderProcessor(),
    new PremiumOrderProcessor(),
    new BulkOrderProcessor(),
];
$freshOrders = [$o1Fresh, $o2Fresh, $o3Fresh];

foreach ($processors as $i => $proc) {
    $proc->process($freshOrders[$i]);
}

// ============================================================
// PATTERN 7: VISITOR - cross-type reports
// ============================================================
echo "--- VISITOR: Generate reports ---\n";

$orders = [$o1Fresh, $o2Fresh, $o3Fresh];

echo "\n  Revenue Report:\n";
$rev = new RevenueReportVisitor();
foreach ($orders as $o) {
    $o->accept($rev);
}
echo "  -- TOTAL NET REVENUE: $" . number_format($rev->total, 2) . "\n";
echo "  -- Breakdown: ";
foreach ($rev->breakdown as $type => $amount) {
    echo "{$type}=$" . number_format($amount, 2) . " ";
}
echo "\n";

echo "\n  Tax Report:\n";
$tax = new TaxReportVisitor();
foreach ($orders as $o) {
    $o->accept($tax);
}
echo "  -- TOTAL TAX: $" . number_format($tax->totalTax, 2) . "\n";

echo "\n" . str_repeat("=", 65) . "\n";
echo "  All 7 patterns demonstrated - connected in one system!\n";
echo str_repeat("=", 65) . "\n";
