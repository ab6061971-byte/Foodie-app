<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>AB's | Menu</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
  <link rel="stylesheet" href="{{ asset('styles.css') }}" />
</head>

<body>

  <!-- HEADER -->
  <header class="site-header">
    <div class="logo">🍴 AB's Fast Food</div>
    <nav class="nav" id="mainNav">
      <a href="{{ route('index') }}">Home</a>
      <a href="{{ route('menu') }}" class="active">Menu</a>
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

  <!-- MENU -->
  <main id="menuPage" class="menu container py-5">
    <div class="text-center mb-5">
      <h1 class="section-title mb-3">Our Delicious Menu</h1>
      <p class="text-secondary" style="font-family: 'Inter', sans-serif; font-size: 1.15rem; font-weight: 400; letter-spacing: -0.1px; max-width: 700px; margin: 0 auto;">Explore our wide variety of cuisines and dishes</p>
    </div>

    <!-- toolbar: search -->
    <div class="menu-toolbar" style="margin: 2.5rem 0 3rem 0;">
      <div class="position-relative" style="max-width: 600px; margin: 0 auto;">
        <div style="background: linear-gradient(135deg, #1e293b 0%, #334155 100%); border: 2px solid #06b6d4; border-radius: 16px; padding: 0.5rem; box-shadow: 0 8px 24px rgba(6, 182, 212, 0.2);">
          <div class="position-relative">
            <input id="searchInput" class="search-input form-control" placeholder="Search dishes by name..." style="padding-left: 3rem; padding-right: 1.5rem; padding-top: 1rem; padding-bottom: 1rem; font-size: 1.05rem; background: #0f172a; border: 2px solid #334155; border-radius: 12px; color: #f8fafc; font-weight: 400;">
            <span style="position: absolute; left: 1.25rem; top: 50%; transform: translateY(-50%); color: #06b6d4; font-size: 1.3rem; pointer-events: none; z-index: 1;">🔍</span>
          </div>
        </div>
        <p style="text-align: center; margin-top: 0.75rem; color: #94a3b8; font-size: 0.9rem; font-family: 'Inter', sans-serif;">Type to search for your favorite dishes</p>
      </div>
    </div>

    <!-- Menu Grid -->
    <section id="menuGrid" class="grid-3 fade-in"><!-- cards injected by app.js --></section>
  </main>

  <!-- DETAILS MODAL -->
  <div id="menuModal" class="modal" aria-hidden="true">
    <div class="modal__backdrop" data-close></div>
    <div class="modal__dialog" role="dialog" aria-modal="true" aria-labelledby="modalTitle" style="max-width: 700px;">
      <button class="modal__close" aria-label="Close" data-close>✕</button>
      <img id="modalImg" alt="" class="modal__img">
      <div class="modal__meta" style="padding: 1.5rem;">
        <h2 id="modalTitle" style="margin: 0 0 1rem 0; color: #f5f5f5; font-size: 1.8rem;"></h2>
        <div style="display: flex; gap: 1rem; margin-bottom: 1rem; flex-wrap: wrap;">
          <span id="modalCuisine" class="badge" style="font-size: 0.9rem; padding: 0.5rem 1rem;"></span>
          <span id="modalPrice" class="price" style="font-size: 1.5rem; color: #06b6d4;"></span>
        </div>
        <div style="margin-bottom: 1.5rem;">
          <h4 style="color: #8b949e; font-size: 0.9rem; margin-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 0.5px;">Description</h4>
          <p id="modalDesc" style="color: #c9d1d9; font-size: 1rem; line-height: 1.7; margin: 0;"></p>
        </div>
        <div id="modalDetails" style="background: #0f141a; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
          <h4 style="color: #8b949e; font-size: 0.9rem; margin-bottom: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Dish Details</h4>
          <div id="modalDetailsContent" style="color: #c9d1d9; font-size: 0.95rem; line-height: 1.8;">
            <!-- Details will be populated here -->
          </div>
        </div>
        <div style="display: flex; gap: 1rem;">
          <button id="modalAddToCart" class="btn btn-primary" style="flex: 1; padding: 0.75rem 1.5rem;">
            🛒 Add to Cart
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- CART MODAL -->
  <div id="cartModal" class="modal" aria-hidden="true">
    <div class="modal__backdrop" data-close></div>
    <div class="modal__dialog" role="dialog" aria-modal="true" aria-labelledby="cartTitle">
      <button class="modal__close" aria-label="Close" data-close>✕</button>
      <h2 id="cartTitle">Your Cart</h2>
      <div id="cartBody" class="muted"></div>
      <div id="cartTotal" style="margin-top:1rem;font-weight:700;"></div>
    </div>
  </div>

  <footer class="site-footer">
    <p>© <span id="year"></span> AB's Fast Food</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
  <script src="{{ asset('auth-check.js') }}"></script>
  <script src="{{ asset('menu-init.js') }}"></script>
  <script src="{{ asset('app.js') }}"></script>
</body>

</html>

