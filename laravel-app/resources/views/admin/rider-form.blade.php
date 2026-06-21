<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Add Rider | Admin</title>
    <link rel="stylesheet" href="{{ asset('styles.css') }}" />
</head>
<body>
    <header class="site-header">
        <div class="logo">🍴 AB's Fast Food - Admin</div>
        <nav class="nav">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.riders') }}" class="active">Riders</a>
        </nav>
    </header>

    <main class="container">
        <h1 class="menu-title">Add New Rider</h1>

        <form action="{{ route('admin.riders.store') }}" method="POST" class="form card" style="max-width:500px;margin:2rem auto;">
            @csrf
            <h2 style="margin-bottom:1.5rem;">Rider Information</h2>
            
            <label for="name">Full Name *</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="email">Email *</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="phone">Phone (Optional)</label>
            <input type="text" id="phone" name="phone" value="{{ old('phone') }}">
            @error('phone')
                <div class="error">{{ $message }}</div>
            @enderror

            <div style="background:#f6f8fa;padding:1rem;border-radius:8px;margin:1rem 0;">
                <p style="margin:0;color:#8b949e;font-size:0.9rem;">
                    <strong>Note:</strong> Username and password will be automatically generated and displayed after creation.
                </p>
            </div>

            <div style="display:flex;gap:1rem;margin-top:1.5rem;">
                <button type="submit" class="btn" style="flex:1;">Create Rider</button>
                <a href="{{ route('admin.riders') }}" class="btn" style="flex:1;text-align:center;background:#6e7681;">Cancel</a>
            </div>
        </form>
    </main>
</body>
</html>

