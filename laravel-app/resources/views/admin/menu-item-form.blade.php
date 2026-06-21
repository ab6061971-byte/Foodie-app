<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ isset($menuItem) ? 'Edit' : 'Create' }} Menu Item | Admin</title>
    <link rel="stylesheet" href="{{ asset('styles.css') }}" />
</head>
<body>
    <header class="site-header">
        <div class="logo">🍴 AB's Fast Food - Admin</div>
        <nav class="nav">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.menu') }}" class="active">Menu</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn" style="background:#ef4444;">Logout</button>
            </form>
        </nav>
    </header>

    <main class="container">
        <h1 class="menu-title">{{ isset($menuItem) ? 'Edit' : 'Create' }} Menu Item</h1>

        <form action="{{ isset($menuItem) ? route('admin.menu.update', $menuItem->id) : route('admin.menu.store') }}" method="POST" class="form card" enctype="multipart/form-data">
            @csrf

            <label for="name">Item Name *</label>
            <input type="text" id="name" name="name" value="{{ old('name', $menuItem->name ?? '') }}" required>
            @error('name')<small class="error">{{ $message }}</small>@enderror

            <label for="description">Description</label>
            <textarea id="description" name="description" rows="3" style="width:100%;padding:0.6rem;border-radius:0.6rem;border:1px solid #30363d;background:#0f141a;color:#f5f5f5;">{{ old('description', $menuItem->description ?? '') }}</textarea>
            @error('description')<small class="error">{{ $message }}</small>@enderror

            <label for="price">Price (RS) *</label>
            <input type="number" id="price" name="price" step="0.01" min="0" value="{{ old('price', $menuItem->price ?? '') }}" required>
            @error('price')<small class="error">{{ $message }}</small>@enderror

            <label for="cuisine">Cuisine *</label>
            <select id="cuisine" name="cuisine" required style="width:100%;padding:0.6rem;border-radius:0.6rem;border:1px solid #30363d;background:#0f141a;color:#f5f5f5;">
                <option value="">Select Cuisine</option>
                <option value="italian" {{ old('cuisine', $menuItem->cuisine ?? '') == 'italian' ? 'selected' : '' }}>Italian</option>
                <option value="chinese" {{ old('cuisine', $menuItem->cuisine ?? '') == 'chinese' ? 'selected' : '' }}>Chinese</option>
                <option value="mexican" {{ old('cuisine', $menuItem->cuisine ?? '') == 'mexican' ? 'selected' : '' }}>Mexican</option>
                <option value="indian" {{ old('cuisine', $menuItem->cuisine ?? '') == 'indian' ? 'selected' : '' }}>Indian</option>
                <option value="american" {{ old('cuisine', $menuItem->cuisine ?? '') == 'american' ? 'selected' : '' }}>American</option>
                <option value="mediterranean" {{ old('cuisine', $menuItem->cuisine ?? '') == 'mediterranean' ? 'selected' : '' }}>Mediterranean</option>
                <option value="thai" {{ old('cuisine', $menuItem->cuisine ?? '') == 'thai' ? 'selected' : '' }}>Thai</option>
            </select>
            @error('cuisine')<small class="error">{{ $message }}</small>@enderror

            <label for="image">Upload Image</label>
            <input type="file" id="image" name="image" accept="image/*" onchange="previewImage(this)">
            @error('image')<small class="error">{{ $message }}</small>@enderror
            <div id="imagePreview" style="margin-top:0.5rem;">
                @if(isset($menuItem) && $menuItem->image_url)
                    <img src="{{ $menuItem->image_url }}" alt="Preview" style="max-width:200px;max-height:200px;border-radius:8px;margin-top:0.5rem;">
                @endif
            </div>

            <label for="image_url" style="margin-top:1rem;">Or Image URL</label>
            <input type="url" id="image_url" name="image_url" value="{{ old('image_url', $menuItem->image_url ?? '') }}" placeholder="https://example.com/image.jpg">
            @error('image_url')<small class="error">{{ $message }}</small>@enderror
            <small class="muted">Leave URL empty if uploading image</small>

            <label style="display:flex;align-items:center;gap:0.5rem;margin-top:1rem;">
                <input type="checkbox" name="is_available" value="1" {{ old('is_available', $menuItem->is_available ?? true) ? 'checked' : '' }}>
                <span>Available</span>
            </label>

            <div style="display:flex;gap:1rem;margin-top:1.5rem;">
                <button type="submit" class="btn btn-primary" style="flex:1;">{{ isset($menuItem) ? 'Update' : 'Create' }} Item</button>
                <a href="{{ route('admin.menu') }}" class="btn" style="flex:1;text-align:center;">Cancel</a>
            </div>
        </form>
    </main>
    <script>
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = '<img src="' + e.target.result + '" alt="Preview" style="max-width:200px;max-height:200px;border-radius:8px;margin-top:0.5rem;">';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>

