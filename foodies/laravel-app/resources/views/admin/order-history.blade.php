<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Order History | Admin</title>
    <link rel="stylesheet" href="{{ asset('styles.css') }}" />
    <style>
        body { overflow-x: hidden; }
        .container { max-width: 100%; padding: 1.5rem; overflow-x: auto; }
        .table-wrapper { overflow-x: auto; width: 100%; margin-top: 1rem; -webkit-overflow-scrolling: touch; }
        .table { width: 100%; min-width: 900px; border-collapse: collapse; margin-top: 1rem; }
        .table th, .table td { padding: 0.75rem; text-align: left; border-bottom: 1px solid #30363d; white-space: nowrap; }
        .table th { background: #0d1117; font-weight: 600; position: sticky; top: 0; z-index: 10; }
        .table td { max-width: 200px; overflow: hidden; text-overflow: ellipsis; }
        .badge-status { padding: 0.25rem 0.5rem; border-radius: 6px; font-size: 0.85rem; font-weight: 600; display: inline-block; }
        .status-delivered { background: #059669; color: #fff; }
        .status-cancelled { background: #ef4444; color: #fff; }
        @media (max-width: 768px) {
            .table { min-width: 800px; }
            .table th, .table td { padding: 0.5rem; font-size: 0.85rem; }
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="logo">🍴 AB's Fast Food - Admin</div>
        <nav class="nav">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.orders') }}">Orders</a>
            <a href="{{ route('admin.order-history') }}" class="active">Order History</a>
            <a href="{{ route('admin.menu') }}">Menu</a>
            <a href="{{ route('admin.sales') }}">Sales</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn" style="background:#ef4444;">Logout</button>
            </form>
        </nav>
    </header>

    <main class="container">
        <h1 class="menu-title">Order History</h1>

        <section class="card" style="overflow: hidden;">
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Type</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Rider</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td>{{ $order->order_number }}</td>
                        <td>
                            <span class="badge-status" style="background:{{ $order->order_type === 'takeaway' ? '#3b82f6' : '#10b981' }};color:white;">
                                {{ ucfirst($order->order_type ?? 'delivery') }}
                            </span>
                        </td>
                        <td>{{ $order->customer_name }}</td>
                        <td>RS{{ number_format($order->total_amount, 2) }}</td>
                        <td>
                            <span class="badge-status status-{{ $order->status }}">
                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                            </span>
                        </td>
                        <td>{{ $order->order_type === 'delivery' ? ($order->rider ? $order->rider->name : 'Not assigned') : 'N/A' }}</td>
                        <td>{{ $order->created_at->format('M d, Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align:center;color:#8b949e;">No order history</td>
                    </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div style="margin-top:1rem; padding: 0 0.75rem;">
                {{ $orders->links() }}
            </div>
        </section>
    </main>
</body>
</html>

