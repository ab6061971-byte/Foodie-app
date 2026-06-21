<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Menu Management | Admin</title>
    <link rel="stylesheet" href="{{ asset('styles.css') }}" />
    <style>
        .menu-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem; margin-top: 1.5rem; }
        .menu-item-card { background: #161b22; border: 1px solid #30363d; border-radius: 12px; padding: 1rem; }
        .menu-item-card img { width: 100%; height: 150px; object-fit: cover; border-radius: 8px; margin-bottom: 0.75rem; }
        .actions { display: flex; gap: 0.5rem; margin-top: 1rem; }
        .btn-danger { background: #ef4444; }
        .btn-danger:hover { background: #dc2626; }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="logo">🍴 AB's Fast Food - Admin</div>
        <nav class="nav">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.orders') }}">Orders</a>
            <a href="{{ route('admin.order-history') }}">Order History</a>
            <a href="{{ route('admin.menu') }}" class="active">Menu</a>
            <a href="{{ route('admin.sales') }}">Sales</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn" style="background:#ef4444;">Logout</button>
            </form>
        </nav>
    </header>

    <main class="container">
        <div style="display:flex;justify-content:space-between;align-items:center;margin:2rem 0;">
            <h1 class="menu-title" style="margin:0;">Menu Management</h1>
            <a href="{{ route('admin.menu.create') }}" class="btn">Add New Item</a>
        </div>

        <div class="menu-grid">
            @forelse($menuItems as $item)
            <div class="menu-item-card">
                <img src="{{ $item->image_url }}" alt="{{ $item->name }}">
                <h3>{{ $item->name }}</h3>
                <p class="muted">{{ $item->description }}</p>
                <div style="display:flex;justify-content:space-between;margin:0.5rem 0;">
                    <span class="badge">{{ ucfirst($item->cuisine) }}</span>
                    <span class="price">RS{{ number_format($item->price, 2) }}</span>
                </div>
                <div style="margin:0.5rem 0;">
                    <span class="badge" style="{{ $item->is_available ? 'background:#10b981;' : 'background:#ef4444;' }}">
                        {{ $item->is_available ? 'Available' : 'Unavailable' }}
                    </span>
                </div>
                <div class="actions">
                    <a href="{{ route('admin.menu.edit', $item->id) }}" class="btn" style="flex:1;">Edit</a>
                    <form action="{{ route('admin.menu.delete', $item->id) }}" method="POST" style="flex:1;" onsubmit="return confirm('Are you sure you want to delete this item?');">
                        @csrf
                        <button type="submit" class="btn btn-danger" style="width:100%;">Delete</button>
                    </form>
                </div>
            </div>
            @empty
            <div class="card" style="grid-column:1/-1;text-align:center;padding:2rem;">
                <p class="muted">No menu items yet. <a href="{{ route('admin.menu.create') }}">Add your first item</a></p>
            </div>
            @endforelse
        </div>
    </main>
</body>
</html>

