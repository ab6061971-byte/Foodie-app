<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Riders Management | Admin</title>
    <link rel="stylesheet" href="{{ asset('styles.css') }}" />
    <style>
        .riders-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem; margin-top: 1.5rem; }
        .rider-card { background: #161b22; border: 1px solid #30363d; border-radius: 12px; padding: 1.5rem; }
        .rider-card h3 { margin-bottom: 0.5rem; color: #58a6ff; }
        .rider-info { margin: 0.5rem 0; color: #8b949e; }
        .rider-info strong { color: #c9d1d9; }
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
            <a href="{{ route('admin.riders') }}" class="active">Riders</a>
            <a href="{{ route('admin.sales') }}">Sales</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn" style="background:#ef4444;">Logout</button>
            </form>
        </nav>
    </header>

    <main class="container">
        <div style="display:flex;justify-content:space-between;align-items:center;margin:2rem 0;">
            <h1 class="menu-title" style="margin:0;">Riders Management</h1>
            <a href="{{ route('admin.riders.create') }}" class="btn">Add New Rider</a>
        </div>

        @if(session('success'))
            <div style="background:#10b981;color:white;padding:1rem;border-radius:8px;margin-bottom:1rem;">
                {{ session('success') }}
                @if(session('rider_credentials'))
                    <div style="margin-top:0.5rem;padding:0.5rem;background:rgba(0,0,0,0.2);border-radius:4px;">
                        <strong>Credentials:</strong><br>
                        Username: <code>{{ session('rider_credentials')['username'] }}</code><br>
                        Password: <code>{{ session('rider_credentials')['password'] }}</code><br>
                        Email: <code>{{ session('rider_credentials')['email'] }}</code>
                    </div>
                @endif
                @if(session('rider_password'))
                    <div style="margin-top:0.5rem;padding:0.5rem;background:rgba(0,0,0,0.2);border-radius:4px;">
                        <strong>New Password:</strong> <code>{{ session('rider_password') }}</code>
                    </div>
                @endif
            </div>
        @endif

        @if(session('error'))
            <div style="background:#ef4444;color:white;padding:1rem;border-radius:8px;margin-bottom:1rem;">
                {{ session('error') }}
            </div>
        @endif

        <div class="riders-grid">
            @forelse($riders as $rider)
            <div class="rider-card">
                <h3>{{ $rider->name }}</h3>
                <div class="rider-info"><strong>Email:</strong> {{ $rider->email }}</div>
                @if($rider->phone)
                <div class="rider-info"><strong>Phone:</strong> {{ $rider->phone }}</div>
                @endif
                <div class="rider-info"><strong>Username:</strong> {{ $rider->username }}</div>
                <div class="rider-info"><strong>Joined:</strong> {{ $rider->created_at->format('M d, Y') }}</div>
                
                <div style="display:flex;gap:0.5rem;margin-top:1rem;">
                    <button type="button" class="btn" onclick="openPasswordModal({{ $rider->id }}, '{{ $rider->name }}')" style="flex:1;background:#3b82f6;">
                        Change Password
                    </button>
                    <form action="{{ route('admin.riders.delete', $rider->id) }}" method="POST" style="flex:1;" onsubmit="return confirm('Are you sure you want to delete {{ $rider->name }}? This action cannot be undone.');">
                        @csrf
                        <button type="submit" class="btn" style="width:100%;background:#ef4444;">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="rider-card" style="grid-column:1/-1;text-align:center;">
                <p class="muted">No riders yet. <a href="{{ route('admin.riders.create') }}">Add your first rider</a></p>
            </div>
            @endforelse
        </div>

        <!-- Password Change Modal -->
        <div id="passwordModal" class="modal" style="display:none;">
            <div class="modal__backdrop" onclick="closePasswordModal()"></div>
            <div class="modal__dialog" style="max-width:400px;">
                <button class="modal__close" onclick="closePasswordModal()">✕</button>
                <h2>Change Password</h2>
                <form id="passwordForm" method="POST" class="form" style="margin-top:1rem;">
                    @csrf
                    <input type="hidden" id="riderId" name="rider_id">
                    <label for="newPassword">New Password (leave empty to auto-generate)</label>
                    <input type="text" id="newPassword" name="password" placeholder="Auto-generate if left empty" minlength="8">
                    <div style="margin-top:1rem;display:flex;gap:0.5rem;">
                        <button type="submit" class="btn" style="flex:1;">Update Password</button>
                        <button type="button" class="btn" onclick="closePasswordModal()" style="flex:1;background:#6e7681;">Cancel</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            function openPasswordModal(riderId, riderName) {
                document.getElementById('riderId').value = riderId;
                document.getElementById('passwordForm').action = '{{ route("admin.riders.update-password", ":id") }}'.replace(':id', riderId);
                document.querySelector('#passwordModal h2').textContent = `Change Password - ${riderName}`;
                document.getElementById('passwordModal').style.display = 'block';
                document.getElementById('passwordModal').classList.add('is-open');
            }

            function closePasswordModal() {
                document.getElementById('passwordModal').style.display = 'none';
                document.getElementById('passwordModal').classList.remove('is-open');
                document.getElementById('passwordForm').reset();
            }

            // Close modal on ESC key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closePasswordModal();
                }
            });
        </script>
    </main>
</body>
</html>

