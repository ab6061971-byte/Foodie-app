<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Rider Dashboard | AB's Fast Food</title>
    <link rel="stylesheet" href="{{ asset('styles.css') }}" />
    <style>
        .orders-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin: 2rem 0; }
        .order-card { background: #161b22; border: 1px solid #30363d; border-radius: 12px; padding: 1.5rem; }
        .order-card h3 { margin-bottom: 1rem; color: #58a6ff; }
        .order-info { margin: 0.5rem 0; }
        .order-info strong { color: #8b949e; }
        .badge-status { padding: 0.25rem 0.5rem; border-radius: 6px; font-size: 0.85rem; font-weight: 600; }
        .status-ready { background: #10b981; color: #fff; }
        .status-out_for_delivery { background: #06b6d4; color: #fff; }
        .status-delivered { background: #059669; color: #fff; }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="logo">🍴 AB's Fast Food - Rider</div>
        <nav class="nav">
            <a href="{{ route('rider.dashboard') }}" class="active">Dashboard</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn" style="background:#ef4444;">Logout</button>
            </form>
        </nav>
    </header>

    <main class="container">
        <div style="display:flex;justify-content:space-between;align-items:center;margin:2rem 0;">
            <h1 class="menu-title" style="margin:0;">Rider Dashboard</h1>
            <div style="display:flex;align-items:center;gap:1rem;">
                <span style="color:#8b949e;">Status:</span>
                <label style="display:flex;align-items:center;gap:0.5rem;cursor:pointer;">
                    <input type="checkbox" id="availabilityToggle" {{ $rider->is_available ? 'checked' : '' }} style="width:20px;height:20px;cursor:pointer;">
                    <span id="availabilityStatus" style="font-weight:600;{{ $rider->is_available ? 'color:#10b981;' : 'color:#ef4444;' }}">
                        {{ $rider->is_available ? 'Available' : 'Unavailable' }}
                    </span>
                </label>
            </div>
        </div>

        <script>
            document.getElementById('availabilityToggle').addEventListener('change', function() {
                const isAvailable = this.checked;
                const statusEl = document.getElementById('availabilityStatus');
                
                fetch('{{ route("rider.toggle-availability") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ is_available: isAvailable })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        statusEl.textContent = data.is_available ? 'Available' : 'Unavailable';
                        statusEl.style.color = data.is_available ? '#10b981' : '#ef4444';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    this.checked = !isAvailable; // Revert on error
                });
            });
        </script>

        <h2 style="margin-top:2rem;">Available Orders</h2>
        <div class="orders-grid">
            @forelse($availableOrders as $order)
            <div class="order-card">
                <h3>Order #{{ $order->order_number }}</h3>
                <div class="order-info"><strong>Customer:</strong> {{ $order->customer_name }}</div>
                <div class="order-info"><strong>Address:</strong> {{ $order->delivery_address }}</div>
                <div class="order-info"><strong>Amount:</strong> RS{{ number_format($order->total_amount, 2) }}</div>
                <div class="order-info"><strong>Status:</strong> <span class="badge-status status-ready">Ready</span></div>
                <form action="{{ route('rider.orders.accept', $order->id) }}" method="POST" style="margin-top:1rem;">
                    @csrf
                    <button type="submit" class="btn" style="width:100%;">Accept Order</button>
                </form>
            </div>
            @empty
            <div class="order-card" style="grid-column:1/-1;text-align:center;">
                <p class="muted">No available orders at the moment</p>
            </div>
            @endforelse
        </div>

        <h2 style="margin-top:3rem;">My Assigned Orders</h2>
        <div class="orders-grid">
            @forelse($assignedOrders as $order)
            <div class="order-card">
                <h3>Order #{{ $order->order_number }}</h3>
                <div class="order-info"><strong>Customer:</strong> {{ $order->customer_name }}</div>
                <div class="order-info"><strong>Phone:</strong> {{ $order->customer_phone }}</div>
                <div class="order-info"><strong>Address:</strong> {{ $order->delivery_address }}</div>
                <div class="order-info"><strong>Amount:</strong> RS{{ number_format($order->total_amount, 2) }}</div>
                <div class="order-info"><strong>Status:</strong> 
                    <form action="{{ route('rider.orders.update-status', $order->id) }}" method="POST" style="display:inline;">
                        @csrf
                        <select name="status" onchange="this.form.submit()" style="background:#0f141a;color:#f5f5f5;border:1px solid #30363d;padding:0.5rem;border-radius:4px;min-width:150px;">
                            <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="preparing" {{ $order->status == 'preparing' ? 'selected' : '' }}>Preparing</option>
                            <option value="ready" {{ $order->status == 'ready' ? 'selected' : '' }}>Ready</option>
                            <option value="out_for_delivery" {{ $order->status == 'out_for_delivery' ? 'selected' : '' }}>Out for Delivery</option>
                            <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                        </select>
                    </form>
                </div>
            </div>
            @empty
            <div class="order-card" style="grid-column:1/-1;text-align:center;">
                <p class="muted">No assigned orders</p>
            </div>
            @endforelse
        </div>

        <h2 style="margin-top:3rem;">Completed Orders</h2>
        <div class="orders-grid">
            @forelse($completedOrders as $order)
            <div class="order-card">
                <h3>Order #{{ $order->order_number }}</h3>
                <div class="order-info"><strong>Customer:</strong> {{ $order->customer_name }}</div>
                <div class="order-info"><strong>Amount:</strong> RS{{ number_format($order->total_amount, 2) }}</div>
                <div class="order-info"><strong>Delivered:</strong> {{ $order->updated_at->format('M d, Y H:i') }}</div>
                <div class="order-info"><strong>Status:</strong> <span class="badge-status status-delivered">Delivered</span></div>
            </div>
            @empty
            <div class="order-card" style="grid-column:1/-1;text-align:center;">
                <p class="muted">No completed orders yet</p>
            </div>
            @endforelse
        </div>
    </main>
</body>
</html>

