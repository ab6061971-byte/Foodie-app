<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Dashboard | AB's Fast Food</title>
    <link rel="stylesheet" href="{{ asset('styles.css') }}" />
    <style>
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }
        .stat-card {
            background: #161b22;
            border: 1px solid #30363d;
            border-radius: 12px;
            padding: 1.5rem;
        }
        .stat-card h3 {
            color: #8b949e;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
        .stat-card .value {
            font-size: 2rem;
            font-weight: 700;
            color: #58a6ff;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        .table th, .table td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid #30363d;
        }
        .table th {
            background: #0d1117;
            font-weight: 600;
        }
        .badge-status {
            padding: 0.25rem 0.5rem;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .status-pending { background: #f59e0b; color: #000; }
        .status-confirmed { background: #3b82f6; color: #fff; }
        .status-preparing { background: #8b5cf6; color: #fff; }
        .status-ready { background: #10b981; color: #fff; }
        .status-out_for_delivery { background: #06b6d4; color: #fff; }
        .status-delivered { background: #059669; color: #fff; }
        .status-cancelled { background: #ef4444; color: #fff; }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="logo">🍴 AB's Fast Food - Admin</div>
        <nav class="nav">
            <a href="{{ route('admin.dashboard') }}" class="active">Dashboard</a>
            <a href="{{ route('admin.orders') }}">Orders</a>
            <a href="{{ route('admin.order-history') }}">Order History</a>
            <a href="{{ route('admin.menu') }}">Menu</a>
            <a href="{{ route('admin.riders') }}">Riders</a>
            <a href="{{ route('admin.sales') }}">Sales</a>
            <a href="{{ route('admin.feedbacks') }}">Feedbacks</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn" style="background:#ef4444;">Logout</button>
            </form>
        </nav>
    </header>

    <main class="container">
        <h1 class="menu-title">Admin Dashboard</h1>

        @if(isset($newOrders) && $newOrders->count() > 0)
        <div style="background:#f59e0b;color:#000;padding:1rem;border-radius:8px;margin:1.5rem 0;display:flex;justify-content:space-between;align-items:center;">
            <div>
                <strong>🔔 New Orders Alert!</strong>
                <p style="margin:0.5rem 0 0 0;">You have {{ $newOrders->count() }} new order(s) that need attention.</p>
            </div>
            <a href="{{ route('admin.orders') }}" class="btn" style="background:#000;color:#fff;">View Orders</a>
        </div>
        @endif

        <div class="dashboard-grid">
            <div class="stat-card">
                <h3>Total Orders</h3>
                <div class="value">{{ $totalOrders }}</div>
            </div>
            <div class="stat-card">
                <h3>Pending Orders</h3>
                <div class="value">{{ $pendingOrders }}</div>
            </div>
            <div class="stat-card">
                <h3>Today's Orders</h3>
                <div class="value">{{ $todayOrders }}</div>
            </div>
            <div class="stat-card">
                <h3>Total Revenue</h3>
                <div class="value">RS{{ number_format($totalRevenue, 2) }}</div>
            </div>
            <div class="stat-card">
                <h3>Today's Revenue</h3>
                <div class="value">RS{{ number_format($todayRevenue, 2) }}</div>
            </div>
        </div>

        <section class="card" style="margin-top: 2rem;">
            <h2>New Orders (Pending/Confirmed)</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(isset($newOrders) ? $newOrders : $recentOrders as $order)
                    <tr>
                        <td>{{ $order->order_number }}</td>
                        <td>{{ $order->customer_name }}</td>
                        <td>RS{{ number_format($order->total_amount, 2) }}</td>
                        <td>
                            <span style="background:{{ $order->order_type == 'delivery' ? '#3b82f6' : '#10b981' }};color:#fff;padding:0.25rem 0.5rem;border-radius:4px;font-size:0.85rem;">
                                {{ ucfirst($order->order_type ?? 'delivery') }}
                            </span>
                        </td>
                        <td>
                            <span class="badge-status status-{{ $order->status }}">
                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                            </span>
                        </td>
                        <td>{{ $order->created_at->format('M d, Y H:i') }}</td>
                        <td>
                            <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <select name="status" onchange="this.form.submit()" style="background:#0f141a;color:#f5f5f5;border:1px solid #30363d;padding:0.25rem;border-radius:4px;">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                    <option value="preparing" {{ $order->status == 'preparing' ? 'selected' : '' }}>Preparing</option>
                                    <option value="ready" {{ $order->status == 'ready' ? 'selected' : '' }}>Ready</option>
                                    <option value="out_for_delivery" {{ $order->status == 'out_for_delivery' ? 'selected' : '' }}>Out for Delivery</option>
                                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align:center;color:#8b949e;">No orders yet</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>

