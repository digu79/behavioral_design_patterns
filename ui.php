<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Design Pattern Trigger Map</title>
    <script src="https://cdn.jsdelivr.net/npm/mermaid@10/dist/mermaid.min.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #0f1117;
            color: #e2e8f0;
            line-height: 1.6;
        }

        .hero {
            text-align: center;
            padding: 3rem 1rem 2rem;
            background: linear-gradient(135deg, #1a1d2e 0%, #0f1117 100%);
            border-bottom: 1px solid #2d3348;
        }

        .hero h1 {
            font-size: 2.2rem;
            font-weight: 700;
            background: linear-gradient(135deg, #60a5fa, #a78bfa);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
        }

        .hero p {
            color: #94a3b8;
            font-size: 1.05rem;
            max-width: 600px;
            margin: 0 auto;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1.5rem;
        }

        .section-title {
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: #f1f5f9;
        }

        .overview-card {
            background: #1a1d2e;
            border: 1px solid #2d3348;
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 2.5rem;
        }

        .overview-card .mermaid {
            display: flex;
            justify-content: center;
        }

        .pattern-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(540px, 1fr));
            gap: 1.5rem;
        }

        .pattern-card {
            background: #1a1d2e;
            border: 1px solid #2d3348;
            border-radius: 12px;
            overflow: hidden;
            transition: border-color 0.2s;
        }

        .pattern-card:hover {
            border-color: #4f64f7;
        }

        .pattern-card-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #2d3348;
            cursor: pointer;
            user-select: none;
        }

        .pattern-card-header:hover {
            background: #1e2235;
        }

        .pattern-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 700;
            flex-shrink: 0;
        }

        .badge-state { background: #1e40af; color: #93c5fd; }
        .badge-observer { background: #065f46; color: #6ee7b7; }
        .badge-chain { background: #92400e; color: #fcd34d; }
        .badge-command { background: #7c2d12; color: #fdba74; }
        .badge-mediator { background: #581c87; color: #d8b4fe; }
        .badge-template { background: #164e63; color: #67e8f9; }
        .badge-visitor { background: #831843; color: #f9a8d4; }

        .pattern-card-header h3 {
            font-size: 1.05rem;
            font-weight: 600;
            flex: 1;
        }

        .trigger-label {
            font-size: 0.75rem;
            color: #64748b;
            background: #0f1117;
            padding: 0.25rem 0.6rem;
            border-radius: 4px;
            white-space: nowrap;
        }

        .chevron {
            color: #64748b;
            transition: transform 0.2s;
            font-size: 1.2rem;
        }

        .pattern-card.open .chevron {
            transform: rotate(180deg);
        }

        .pattern-card-body {
            padding: 1.5rem;
            display: none;
        }

        .pattern-card.open .pattern-card-body {
            display: block;
        }

        .meta-row {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .meta-tag {
            font-size: 0.75rem;
            padding: 0.2rem 0.5rem;
            border-radius: 4px;
            background: #2d3348;
            color: #94a3b8;
        }

        .meta-tag.file {
            font-family: 'SF Mono', 'Fira Code', monospace;
            color: #60a5fa;
        }

        .diagram-wrap {
            background: #141620;
            border-radius: 8px;
            padding: 1.25rem;
            overflow-x: auto;
        }

        .diagram-wrap .mermaid {
            display: flex;
            justify-content: center;
        }

        .connections {
            margin-top: 1rem;
            padding: 0.75rem 1rem;
            background: #141620;
            border-radius: 8px;
            font-size: 0.85rem;
            color: #94a3b8;
        }

        .connections strong {
            color: #e2e8f0;
        }

        @media (max-width: 600px) {
            .pattern-grid {
                grid-template-columns: 1fr;
            }
            .hero h1 { font-size: 1.6rem; }
        }
    </style>
</head>
<body>

<div class="hero">
    <h1>Pattern Trigger Map</h1>
    <p>Visual overview of which code triggers which behavioral design pattern in the E-Commerce Order System.</p>
</div>

<div class="container">

    <h2 class="section-title">System Integration Overview</h2>
    <div class="overview-card">
        <pre class="mermaid">
flowchart LR
    subgraph domain [Order Domain]
        Order["Order\n(orderId, items, total)"]
    end

    subgraph internal [Embedded in Order]
        State["State Pattern\npay/ship/deliver/cancel"]
        Observer["Observer Pattern\nnotify on setState"]
        Visitor["Visitor Pattern\naccept(visitor)"]
    end

    subgraph external [External to Order]
        Command["Command Pattern\nexecute/undo"]
        Chain["Chain of Responsibility\nvalidation pipeline"]
        Mediator["Mediator Pattern\nservice coordination"]
        Template["Template Method\nprocessing pipeline"]
    end

    Order --> State
    Order --> Observer
    Order --> Visitor
    State -->|"setState()"| Observer
    Command -->|"calls pay/ship"| State
    Chain -->|"reads order"| Order
    Mediator -->|"reads order"| Order
    Template -->|"reads order"| Order
        </pre>
    </div>

    <h2 class="section-title">Pattern Details</h2>
    <div class="pattern-grid">

        <!-- STATE -->
        <div class="pattern-card open">
            <div class="pattern-card-header" onclick="toggleCard(this)">
                <span class="pattern-badge badge-state">1</span>
                <h3>State</h3>
                <span class="trigger-label">Trigger: $order->pay() / ship() / deliver() / cancel()</span>
                <span class="chevron">&#9662;</span>
            </div>
            <div class="pattern-card-body">
                <div class="meta-row">
                    <span class="meta-tag file">State/OrderState.php</span>
                    <span class="meta-tag file">State/CreatedState.php</span>
                    <span class="meta-tag file">State/PaidState.php</span>
                    <span class="meta-tag file">State/ShippedState.php</span>
                    <span class="meta-tag file">State/DeliveredState.php</span>
                    <span class="meta-tag file">State/CancelledState.php</span>
                </div>
                <div class="diagram-wrap">
                    <pre class="mermaid">
stateDiagram-v2
    [*] --> Created
    Created --> Paid : pay()
    Created --> Cancelled : cancel()
    Paid --> Shipped : ship()
    Paid --> Cancelled : cancel()
    Shipped --> Delivered : deliver()
    Shipped --> Cancelled : cancel()
    Delivered --> [*]
    Cancelled --> [*]
                    </pre>
                </div>
                <div class="connections">
                    <strong>Triggers Observer:</strong> Every state transition calls <code>Order::setState()</code> which fires <code>notify()</code> to all registered observers.
                </div>
            </div>
        </div>

        <!-- OBSERVER -->
        <div class="pattern-card">
            <div class="pattern-card-header" onclick="toggleCard(this)">
                <span class="pattern-badge badge-observer">2</span>
                <h3>Observer</h3>
                <span class="trigger-label">Trigger: Order::setState() internally calls notify()</span>
                <span class="chevron">&#9662;</span>
            </div>
            <div class="pattern-card-body">
                <div class="meta-row">
                    <span class="meta-tag file">Observer/OrderObserver.php</span>
                    <span class="meta-tag file">Observer/EmailNotifier.php</span>
                    <span class="meta-tag file">Observer/SMSNotifier.php</span>
                    <span class="meta-tag file">Observer/AnalyticsTracker.php</span>
                </div>
                <div class="diagram-wrap">
                    <pre class="mermaid">
flowchart TD
    A["$order->pay() / ship() / etc."] --> B["OrderState::pay()/ship()"]
    B --> C["$order->setState(new XxxState)"]
    C --> D["Order::notify(oldState, newState)"]
    D --> E["EmailNotifier::onStateChanged()"]
    D --> F["SMSNotifier::onStateChanged()"]
    D --> G["AnalyticsTracker::onStateChanged()"]
                    </pre>
                </div>
                <div class="connections">
                    <strong>Triggered by:</strong> State pattern transitions. Also indirectly by Command pattern (commands call order lifecycle methods).
                </div>
            </div>
        </div>

        <!-- CHAIN OF RESPONSIBILITY -->
        <div class="pattern-card">
            <div class="pattern-card-header" onclick="toggleCard(this)">
                <span class="pattern-badge badge-chain">3</span>
                <h3>Chain of Responsibility</h3>
                <span class="trigger-label">Trigger: $handler->handle($order)</span>
                <span class="chevron">&#9662;</span>
            </div>
            <div class="pattern-card-body">
                <div class="meta-row">
                    <span class="meta-tag file">ChainOfResponsibility/OrderHandler.php</span>
                    <span class="meta-tag file">ChainOfResponsibility/StockCheckHandler.php</span>
                    <span class="meta-tag file">ChainOfResponsibility/PaymentValidationHandler.php</span>
                    <span class="meta-tag file">ChainOfResponsibility/FraudCheckHandler.php</span>
                </div>
                <div class="diagram-wrap">
                    <pre class="mermaid">
flowchart LR
    A["$stock->handle($order)"] --> B["StockCheckHandler\nprocess()"]
    B -->|pass| C["PaymentValidationHandler\nprocess()"]
    C -->|pass| D["FraudCheckHandler\nprocess()"]
    D -->|pass| E["VALIDATED"]
    B -->|fail| F["REJECTED"]
    C -->|fail| F
    D -->|fail| F
                    </pre>
                </div>
                <div class="connections">
                    <strong>Read-only:</strong> Does not modify order state or trigger observers. Returns boolean pass/fail.
                </div>
            </div>
        </div>

        <!-- COMMAND -->
        <div class="pattern-card">
            <div class="pattern-card-header" onclick="toggleCard(this)">
                <span class="pattern-badge badge-command">4</span>
                <h3>Command</h3>
                <span class="trigger-label">Trigger: $command->execute() / $command->undo()</span>
                <span class="chevron">&#9662;</span>
            </div>
            <div class="pattern-card-body">
                <div class="meta-row">
                    <span class="meta-tag file">Command/OrderCommand.php</span>
                    <span class="meta-tag file">Command/PayOrderCommand.php</span>
                    <span class="meta-tag file">Command/ShipOrderCommand.php</span>
                    <span class="meta-tag file">Command/CancelOrderCommand.php</span>
                </div>
                <div class="diagram-wrap">
                    <pre class="mermaid">
flowchart TD
    A["$payCmd->execute()"] --> B["PayOrderCommand\nstores previous state"]
    B --> C["$order->pay()"]
    C --> D["State Pattern\nCreated -> Paid"]
    D --> E["Observer Pattern\nnotify all listeners"]

    F["$shipCmd->undo()"] --> G["ShipOrderCommand\nrestores previous state"]
    G --> H["Log: undo operation"]
                    </pre>
                </div>
                <div class="connections">
                    <strong>Cascades to:</strong> State pattern (via order lifecycle methods) which then cascades to Observer pattern.
                </div>
            </div>
        </div>

        <!-- MEDIATOR -->
        <div class="pattern-card">
            <div class="pattern-card-header" onclick="toggleCard(this)">
                <span class="pattern-badge badge-mediator">5</span>
                <h3>Mediator</h3>
                <span class="trigger-label">Trigger: $mediator->coordinate($order)</span>
                <span class="chevron">&#9662;</span>
            </div>
            <div class="pattern-card-body">
                <div class="meta-row">
                    <span class="meta-tag file">Mediator/OrderMediator.php</span>
                    <span class="meta-tag file">Mediator/InventoryService.php</span>
                    <span class="meta-tag file">Mediator/PaymentService.php</span>
                    <span class="meta-tag file">Mediator/ShippingService.php</span>
                    <span class="meta-tag file">Mediator/NotificationService.php</span>
                </div>
                <div class="diagram-wrap">
                    <pre class="mermaid">
flowchart TD
    A["$mediator->coordinate($order)"] --> B["InventoryService\nreserve()"]
    B --> C["PaymentService\ncharge()"]
    C -->|success| D["ShippingService\narrange()"]
    D --> E["NotificationService\nconfirm()"]
    E --> F["return true"]
    C -->|failure| G["InventoryService\nrelease() ROLLBACK"]
    G --> H["return false"]
                    </pre>
                </div>
                <div class="connections">
                    <strong>Standalone:</strong> Services communicate only through the mediator. Does not trigger State/Observer patterns directly.
                </div>
            </div>
        </div>

        <!-- TEMPLATE METHOD -->
        <div class="pattern-card">
            <div class="pattern-card-header" onclick="toggleCard(this)">
                <span class="pattern-badge badge-template">6</span>
                <h3>Template Method</h3>
                <span class="trigger-label">Trigger: $processor->process($order)</span>
                <span class="chevron">&#9662;</span>
            </div>
            <div class="pattern-card-body">
                <div class="meta-row">
                    <span class="meta-tag file">TemplateMethod/OrderProcessor.php</span>
                    <span class="meta-tag file">TemplateMethod/StandardOrderProcessor.php</span>
                    <span class="meta-tag file">TemplateMethod/PremiumOrderProcessor.php</span>
                    <span class="meta-tag file">TemplateMethod/BulkOrderProcessor.php</span>
                </div>
                <div class="diagram-wrap">
                    <pre class="mermaid">
flowchart LR
    A["process($order)"] --> B["validate()"]
    B --> C["applyDiscounts()\n*abstract*"]
    C --> D["processPayment()\n*abstract*"]
    D --> E["arrangeFulfillment()\n*abstract*"]
    E --> F["sendNotification()"]

    subgraph variants [Concrete Implementations]
        G["StandardOrderProcessor\n0% discount, standard ship"]
        H["PremiumOrderProcessor\n10% discount, priority ship"]
        I["BulkOrderProcessor\n15% discount, freight ship"]
    end
                    </pre>
                </div>
                <div class="connections">
                    <strong>Standalone pipeline:</strong> Fixed algorithm skeleton. Subclasses customize abstract steps. Does not trigger State/Observer.
                </div>
            </div>
        </div>

        <!-- VISITOR -->
        <div class="pattern-card">
            <div class="pattern-card-header" onclick="toggleCard(this)">
                <span class="pattern-badge badge-visitor">7</span>
                <h3>Visitor</h3>
                <span class="trigger-label">Trigger: $order->accept($visitor)</span>
                <span class="chevron">&#9662;</span>
            </div>
            <div class="pattern-card-body">
                <div class="meta-row">
                    <span class="meta-tag file">Visitor/OrderVisitor.php</span>
                    <span class="meta-tag file">Visitor/RevenueReportVisitor.php</span>
                    <span class="meta-tag file">Visitor/TaxReportVisitor.php</span>
                </div>
                <div class="diagram-wrap">
                    <pre class="mermaid">
flowchart TD
    A["$order->accept($visitor)"] --> B{Order Type?}
    B -->|StandardOrder| C["$visitor->visitStandardOrder($this)"]
    B -->|PremiumOrder| D["$visitor->visitPremiumOrder($this)"]
    B -->|BulkOrder| E["$visitor->visitBulkOrder($this)"]

    C --> F["RevenueReportVisitor\naccumulates revenue"]
    D --> F
    E --> F

    C --> G["TaxReportVisitor\ncalculates tax by type"]
    D --> G
    E --> G
                    </pre>
                </div>
                <div class="connections">
                    <strong>Double dispatch:</strong> Each order subclass calls the correct visitor method. Read-only reporting, no state changes.
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    mermaid.initialize({
        startOnLoad: true,
        theme: 'dark',
        themeVariables: {
            primaryColor: '#2563eb',
            primaryTextColor: '#e2e8f0',
            primaryBorderColor: '#3b82f6',
            lineColor: '#64748b',
            secondaryColor: '#1e293b',
            tertiaryColor: '#1a1d2e',
            background: '#141620',
            mainBkg: '#1e293b',
            nodeBorder: '#3b82f6',
            clusterBkg: '#1a1d2e',
            clusterBorder: '#2d3348',
            titleColor: '#e2e8f0',
            edgeLabelBackground: '#1a1d2e'
        },
        flowchart: { curve: 'basis', padding: 15 },
        stateDiagram: { padding: 15 }
    });

    function toggleCard(header) {
        const card = header.closest('.pattern-card');
        card.classList.toggle('open');
    }
</script>

</body>
</html>
