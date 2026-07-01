<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Sales Monitoring | Admin</title>
    <link rel="stylesheet" href="{{ asset('styles.css') }}" />
    <style>
        .sales-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin: 2rem 0; }
        .sales-card { background: #161b22; border: 1px solid #30363d; border-radius: 12px; padding: 1.5rem; }
        .sales-card h3 { color: #8b949e; font-size: 0.9rem; margin-bottom: 1rem; }
        .sales-item { display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid #30363d; }
        .sales-item:last-child { border-bottom: none; }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="logo">🍴 AB's Fast Food - Admin</div>
        <nav class="nav">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.orders') }}">Orders</a>
            <a href="{{ route('admin.order-history') }}">Order History</a>
            <a href="{{ route('admin.menu') }}">Menu</a>
            <a href="{{ route('admin.sales') }}" class="active">Sales</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn" style="background:#ef4444;">Logout</button>
            </form>
        </nav>
    </header>

    <main class="container">
        <h1 class="menu-title">Sales Monitoring</h1>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1rem;margin:2rem 0;">
            <div class="sales-card">
                <h3>Total Orders</h3>
                <div style="font-size:2rem;font-weight:700;color:#58a6ff;">{{ $deliveryOrders + $takeawayOrders }}</div>
            </div>
            <div class="sales-card">
                <h3>Delivery Orders</h3>
                <div style="font-size:2rem;font-weight:700;color:#10b981;">{{ $deliveryOrders }}</div>
            </div>
            <div class="sales-card">
                <h3>Takeaway Orders</h3>
                <div style="font-size:2rem;font-weight:700;color:#3b82f6;">{{ $takeawayOrders }}</div>
            </div>
        </div>

        <div class="sales-grid">
            <div class="sales-card">
                <h3>Daily Sales (Last 30 Days)</h3>
                @forelse($salesData as $sale)
                <div class="sales-item">
                    <span>{{ \Carbon\Carbon::parse($sale->date)->format('M d, Y') }}</span>
                    <span style="font-weight:700;">RS{{ number_format($sale->revenue, 2) }} ({{ $sale->count }} orders)</span>
                </div>
                @empty
                <p class="muted">No sales data available</p>
                @endforelse
            </div>

            <div class="sales-card">
                <h3>Monthly Sales</h3>
                @forelse($monthlySales as $sale)
                <div class="sales-item">
                    <span>{{ \Carbon\Carbon::create($sale->year, $sale->month)->format('F Y') }}</span>
                    <span style="font-weight:700;">RS{{ number_format($sale->revenue, 2) }} ({{ $sale->count }} orders)</span>
                </div>
                @empty
                <p class="muted">No monthly data available</p>
                @endforelse
            </div>

            <div class="sales-card">
                <h3>Top Selling Items</h3>
                @forelse($topItems as $item)
                <div class="sales-item">
                    <span>{{ $item['name'] }}</span>
                    <span style="font-weight:700;">{{ $item['quantity'] }} sold (RS{{ number_format($item['revenue'], 2) }})</span>
                </div>
                @empty
                <p class="muted">No items data available</p>
                @endforelse
            </div>
        </div>
    </main>
</body>
</html>

