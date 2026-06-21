<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Feedbacks | Admin</title>
    <link rel="stylesheet" href="{{ asset('styles.css') }}" />
    <style>
        .feedback-card {
            background: #161b22;
            border: 1px solid #30363d;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
        }
        .feedback-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 1rem;
        }
        .rating-stars {
            color: #fbbf24;
            font-size: 1.2rem;
        }
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .status-approved { background: #10b981; color: #fff; }
        .status-pending { background: #f59e0b; color: #000; }
        .status-hidden { background: #6b7280; color: #fff; }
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
            <a href="{{ route('admin.riders') }}">Riders</a>
            <a href="{{ route('admin.sales') }}">Sales</a>
            <a href="{{ route('admin.feedbacks') }}" class="active">Feedbacks</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn" style="background:#ef4444;">Logout</button>
            </form>
        </nav>
    </header>

    <main class="container">
        <h1 class="menu-title">Customer Feedbacks</h1>

        @if(session('success'))
            <div style="background:#10b981;color:#fff;padding:1rem;border-radius:8px;margin:1rem 0;">
                {{ session('success') }}
            </div>
        @endif

        @if($feedbacks->count() > 0)
            @foreach($feedbacks as $feedback)
            <div class="feedback-card">
                <div class="feedback-header">
                    <div>
                        <h3 style="margin:0 0 0.5rem 0;">{{ $feedback->customer_name }}</h3>
                        <p style="margin:0;color:#8b949e;font-size:0.9rem;">
                            Order: {{ $feedback->order->order_number ?? 'N/A' }} | 
                            {{ $feedback->created_at->format('M d, Y h:i A') }}
                        </p>
                    </div>
                    <div>
                        <span class="status-badge status-{{ $feedback->is_approved ? 'approved' : 'pending' }}">
                            {{ $feedback->is_approved ? 'Approved' : 'Pending' }}
                        </span>
                        @if($feedback->is_visible)
                            <span class="status-badge status-approved" style="margin-left:0.5rem;">Visible</span>
                        @else
                            <span class="status-badge status-hidden" style="margin-left:0.5rem;">Hidden</span>
                        @endif
                    </div>
                </div>
                
                <div style="margin-bottom:1rem;">
                    <span class="rating-stars">
                        @for($i = 0; $i < $feedback->rating; $i++)⭐@endfor
                    </span>
                    <span style="margin-left:0.5rem;color:#8b949e;">({{ $feedback->rating }}/5)</span>
                </div>

                @if($feedback->feedback)
                <p style="color:#c9d1d9;margin:0 0 1rem 0;">{{ $feedback->feedback }}</p>
                @endif

                <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                    @if(!$feedback->is_approved)
                    <form action="{{ route('admin.feedbacks.approve', $feedback->id) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn" style="background:#10b981;">Approve & Show</button>
                    </form>
                    @endif
                    
                    @if($feedback->is_visible)
                    <form action="{{ route('admin.feedbacks.hide', $feedback->id) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn" style="background:#6b7280;">Hide from Homepage</button>
                    </form>
                    @endif

                    <form action="{{ route('admin.feedbacks.delete', $feedback->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this feedback?');">
                        @csrf
                        <button type="submit" class="btn" style="background:#ef4444;">Delete</button>
                    </form>
                </div>
            </div>
            @endforeach

            <div style="margin-top:2rem;">
                {{ $feedbacks->links() }}
            </div>
        @else
            <div style="text-align:center;padding:3rem;color:#8b949e;">
                <p>No feedbacks submitted yet.</p>
            </div>
        @endif
    </main>
</body>
</html>

