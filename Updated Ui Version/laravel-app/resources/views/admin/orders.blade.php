<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Track Orders | Admin</title>
    <link rel="stylesheet" href="{{ asset('styles.css') }}" />
    <style>
        body { overflow-x: hidden; }
        .container { max-width: 100%; padding: 1.5rem; overflow-x: auto; }
        .table-wrapper { overflow-x: auto; width: 100%; margin-top: 1rem; -webkit-overflow-scrolling: touch; }
        .table { width: 100%; min-width: 1200px; border-collapse: collapse; margin-top: 1rem; }
        .table th, .table td { padding: 0.75rem; text-align: left; border-bottom: 1px solid #30363d; white-space: nowrap; }
        .table th { background: #0d1117; font-weight: 600; position: sticky; top: 0; z-index: 10; }
        .table td { max-width: 200px; overflow: hidden; text-overflow: ellipsis; }
        .table td:nth-child(4), .table td:nth-child(5) { max-width: 150px; }
        .badge-status { padding: 0.25rem 0.5rem; border-radius: 6px; font-size: 0.85rem; font-weight: 600; display: inline-block; }
        .status-pending { background: #f59e0b; color: #000; }
        .status-confirmed { background: #3b82f6; color: #fff; }
        .status-preparing { background: #8b5cf6; color: #fff; }
        .status-ready { background: #10b981; color: #fff; }
        .status-out_for_delivery { background: #06b6d4; color: #fff; }
        .status-delivered { background: #059669; color: #fff; }
        .status-cancelled { background: #ef4444; color: #fff; }
        select { max-width: 100%; font-size: 0.85rem; }
        @media (max-width: 768px) {
            .table { min-width: 1000px; }
            .table th, .table td { padding: 0.5rem; font-size: 0.85rem; }
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="logo">🍴 AB's Fast Food - Admin</div>
        <nav class="nav">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.orders') }}" class="active">Orders</a>
            <a href="{{ route('admin.order-history') }}">Order History</a>
            <a href="{{ route('admin.menu') }}">Menu</a>
            <a href="{{ route('admin.sales') }}">Sales</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn" style="background:#ef4444;">Logout</button>
            </form>
        </nav>
    </header>

    <main class="container">
        <h1 class="menu-title">Track Orders</h1>

        <section class="card" style="overflow: hidden;">
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Type</th>
                            <th>Customer</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Rider</th>
                            <th>Date</th>
                            <th>Actions</th>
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
                        <td>{{ $order->customer_phone }}</td>
                        <td>{{ $order->order_type === 'takeaway' ? 'Takeaway' : Str::limit($order->delivery_address, 30) }}</td>
                        <td>RS{{ number_format($order->total_amount, 2) }}</td>
                        <td>
                            <span class="badge-status status-{{ $order->status }}">
                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                            </span>
                        </td>
                        <td>
                            @if($order->order_type === 'delivery')
                            <form action="{{ route('admin.orders.assign-rider', $order->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <select name="rider_id" onchange="this.form.submit()" style="background:#0f141a;color:#f5f5f5;border:1px solid #30363d;padding:0.25rem;border-radius:4px;min-width:150px;">
                                    <option value="">Not assigned</option>
                                    @foreach($riders as $rider)
                                        <option value="{{ $rider->id }}" {{ $order->rider_id == $rider->id ? 'selected' : '' }}>{{ $rider->name }}</option>
                                    @endforeach
                                </select>
                            </form>
                            @else
                            <span class="muted">N/A</span>
                            @endif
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
                        <td colspan="10" style="text-align:center;color:#8b949e;">No orders found</td>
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

