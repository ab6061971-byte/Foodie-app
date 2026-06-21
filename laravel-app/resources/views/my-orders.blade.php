<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>AB's | My Orders</title>
  <link rel="stylesheet" href="{{ asset('styles.css') }}" />
</head>

<body>

  <!-- HEADER -->
  <header class="site-header">
    <div class="logo">🍴 AB's Fast Food</div>
    <nav class="nav" id="mainNav">
      <a href="{{ route('index') }}">Home</a>
      <a href="{{ route('menu') }}">Menu</a>
      <a href="{{ route('cart') }}">Cart</a>
      <span id="authNav">
        <!-- User info will be shown here when logged in -->
      </span>
      <div class="customer-dropdown">
        <button class="customer-dropdown-btn" type="button">Customer ▼</button>
        <div class="customer-dropdown-content">
          <a href="{{ route('login') }}">🔐 Login</a>
          <a href="{{ route('signup') }}">✨ Sign Up</a>
        </div>
      </div>
      <a href="{{ route('admin.login') }}" style="color:#8b949e;font-size:0.85rem;">Admin</a>
      <a href="{{ route('rider.login') }}" style="color:#8b949e;font-size:0.85rem;">Rider</a>
    </nav>
  </header>

  <!-- MY ORDERS -->
  <main class="container" style="padding:2rem 1rem;">
    <h1 class="menu-title">My Orders</h1>

    @if($orders->count() > 0)
      <div style="margin-top:2rem;">
        @foreach($orders as $order)
          <div class="card" style="margin-bottom:1.5rem;padding:1.5rem;">
            <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:1rem;flex-wrap:wrap;gap:1rem;">
              <div>
                <h3 style="margin:0 0 0.5rem 0;color:#06b6d4;">Order #{{ $order->order_number }}</h3>
                <p style="margin:0;color:#8b949e;font-size:0.9rem;">
                  Placed on {{ $order->created_at->format('M d, Y h:i A') }}
                </p>
              </div>
              <div style="text-align:right;">
                <span class="badge" style="
                  background: {{ $order->status === 'delivered' ? '#06b6d4' : ($order->status === 'cancelled' ? '#ef4444' : '#f59e0b') }};
                  color:white;
                  padding:0.5rem 1rem;
                  border-radius:4px;
                  font-weight:500;
                ">
                  {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                </span>
                <p style="margin:0.5rem 0 0 0;font-size:1.2rem;font-weight:700;color:#06b6d4;">
                  RS{{ number_format($order->total_amount, 2) }}
                </p>
              </div>
            </div>

            <div style="margin-bottom:1rem;">
              <h4 style="margin:0 0 0.5rem 0;font-size:1rem;">Order Items:</h4>
              <div style="background:#f6f8fa;padding:1rem;border-radius:4px;">
                @if(is_array($order->order_items))
                  @foreach($order->order_items as $item)
                    @php
                      $menuItem = isset($item['id']) ? $menuItems->get($item['id']) : null;
                      $itemImg = $menuItem ? $menuItem->image_url : ($item['img'] ?? 'https://via.placeholder.com/100x100?text=No+Image');
                      $itemDesc = $menuItem ? $menuItem->description : ($item['desc'] ?? '');
                    @endphp
                    <div style="display:flex;gap:1rem;padding:0.75rem 0;border-bottom:1px solid #e1e4e8;align-items:center;">
                      <img src="{{ $itemImg }}" alt="{{ $item['name'] ?? 'Item' }}" style="width:80px;height:80px;object-fit:cover;border-radius:8px;">
                      <div style="flex:1;">
                        <div style="font-weight:600;margin-bottom:0.25rem;">{{ $item['name'] ?? 'Item' }} x{{ $item['qty'] ?? 1 }}</div>
                        @if($itemDesc)
                          <div style="color:#8b949e;font-size:0.85rem;margin-bottom:0.25rem;">{{ Str::limit($itemDesc, 60) }}</div>
                        @endif
                        <div style="color:#8b949e;font-size:0.85rem;">RS{{ number_format($item['price'] ?? 0, 2) }} each</div>
                      </div>
                      <div style="font-weight:700;font-size:1.1rem;color:#06b6d4;">
                        RS{{ number_format(($item['price'] ?? 0) * ($item['qty'] ?? 1), 2) }}
                      </div>
                    </div>
                  @endforeach
                @else
                  <p style="margin:0;color:#8b949e;">Items information not available</p>
                @endif
              </div>
            </div>

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1rem;margin-top:1rem;">
              <div>
                <p style="margin:0 0 0.25rem 0;color:#8b949e;font-size:0.85rem;">Order Type</p>
                <p style="margin:0;font-weight:500;">
                  <span class="badge" style="background:{{ $order->order_type === 'takeaway' ? '#3b82f6' : '#10b981' }};color:white;padding:0.25rem 0.5rem;border-radius:4px;">
                    {{ ucfirst($order->order_type ?? 'delivery') }}
                  </span>
                </p>
              </div>
              @if($order->order_type === 'delivery')
              <div>
                <p style="margin:0 0 0.25rem 0;color:#8b949e;font-size:0.85rem;">Delivery Address</p>
                <p style="margin:0;font-weight:500;">{{ $order->delivery_address }}</p>
              </div>
              @endif
              <div>
                <p style="margin:0 0 0.25rem 0;color:#8b949e;font-size:0.85rem;">Payment Method</p>
                <p style="margin:0;font-weight:500;text-transform:uppercase;">{{ $order->payment_method }}</p>
              </div>
              <div>
                <p style="margin:0 0 0.25rem 0;color:#8b949e;font-size:0.85rem;">Phone</p>
                <p style="margin:0;font-weight:500;">{{ $order->customer_phone }}</p>
              </div>
            </div>

            @if($order->status === 'delivered' && !$order->feedback)
            <div style="margin-top:1.5rem;padding:1.5rem;background:#161b22;border:1px solid #30363d;border-radius:8px;">
              <h4 style="margin:0 0 1rem 0;">Share Your Feedback</h4>
              <form action="{{ route('orders.feedback', $order->id) }}" method="POST">
                @csrf
                <div style="margin-bottom:1rem;">
                  <label style="display:block;margin-bottom:0.5rem;">Rating (1-5 stars)</label>
                  <select name="rating" required style="width:100%;padding:0.5rem;background:#0f141a;color:#f5f5f5;border:1px solid #30363d;border-radius:4px;">
                    <option value="">Select Rating</option>
                    <option value="5">⭐⭐⭐⭐⭐ (5 - Excellent)</option>
                    <option value="4">⭐⭐⭐⭐ (4 - Very Good)</option>
                    <option value="3">⭐⭐⭐ (3 - Good)</option>
                    <option value="2">⭐⭐ (2 - Fair)</option>
                    <option value="1">⭐ (1 - Poor)</option>
                  </select>
                </div>
                <div style="margin-bottom:1rem;">
                  <label style="display:block;margin-bottom:0.5rem;">Your Feedback (Optional)</label>
                  <textarea name="feedback" rows="4" style="width:100%;padding:0.5rem;background:#0f141a;color:#f5f5f5;border:1px solid #30363d;border-radius:4px;" placeholder="Tell us about your experience..."></textarea>
                </div>
                <button type="submit" class="btn" style="background:#06b6d4;color:white;">Submit Feedback</button>
              </form>
            </div>
            @elseif($order->feedback)
            <div style="margin-top:1.5rem;padding:1rem;background:#161b22;border:1px solid #30363d;border-radius:8px;">
              <p style="margin:0;color:#8b949e;">✅ Feedback submitted. Thank you!</p>
              <p style="margin:0.5rem 0 0 0;color:#06b6d4;">Rating: @for($i = 0; $i < $order->feedback->rating; $i++)⭐@endfor</p>
              @if($order->feedback->feedback)
                <p style="margin:0.5rem 0 0 0;color:#c9d1d9;">{{ $order->feedback->feedback }}</p>
              @endif
            </div>
            @endif
          </div>
        @endforeach

        <!-- Pagination -->
        <div style="margin-top:2rem;display:flex;justify-content:center;">
          {{ $orders->links() }}
        </div>
      </div>
    @else
      <div style="text-align:center;padding:4rem 2rem;background:#f6f8fa;border-radius:8px;margin-top:2rem;">
        <p style="font-size:1.2rem;color:#8b949e;margin:0 0 1rem 0;">You haven't placed any orders yet.</p>
        <a href="{{ route('menu') }}" class="btn btn-primary">Browse Menu</a>
      </div>
    @endif
  </main>

  <footer class="site-footer">
    <p>© <span id="year"></span> AB's Fast Food</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
  <script src="{{ asset('auth-check.js') }}"></script>
  <script src="{{ asset('app.js') }}"></script>
  <script>
    // Footer year
    document.addEventListener("DOMContentLoaded", () => {
      const y = document.getElementById("year");
      if (y) y.textContent = new Date().getFullYear();
    });
  </script>
</body>

</html>

