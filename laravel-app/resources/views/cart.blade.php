<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>AB's | Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('styles.css') }}" />
</head>

<body>
    <header class="site-header">
        <div class="logo">🍴 AB's Fast Food</div>
        <nav class="nav" id="mainNav">
            <a href="{{ route('index') }}">Home</a>
            <a href="{{ route('menu') }}">Menu</a>
            <a href="{{ route('cart') }}" class="active">Cart</a>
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
    <main class="container py-5">
        <div class="text-center mb-5">
            <h1 class="section-title mb-3">Your Shopping Cart</h1>
            <p class="text-secondary" style="font-family: 'Inter', sans-serif; font-size: 1.15rem; font-weight: 400; letter-spacing: -0.1px;">Review your items before checkout</p>
        </div>
        
        <div id="cartPageBody" class="mb-4"></div>
        
        <div class="card bg-dark-custom border-custom p-4 mb-4" id="cartSummary" style="display: none;">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="mb-0 text-light-custom">Total Amount:</h3>
                <h2 class="mb-0 text-primary" id="cartPageTotal" style="color: #06b6d4 !important;"></h2>
            </div>
        </div>
        
        <div class="text-center">
            <button id="payBtn" class="btn btn-primary btn-lg px-5 py-3" style="font-size: 1.1rem;">
                <span>🛒</span> Proceed to Checkout
            </button>
        </div>
    </main>
    <footer class="site-footer">
        <p>© <span id="year"></span> AB's Fast Food</p>
    </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
  <script src="{{ asset('auth-check.js') }}"></script>
  <script src="{{ asset('app.js') }}"></script>
    <script>
        // --- Cart page logic ---
        function getCart() {
            try {
                return JSON.parse(localStorage.getItem("cart")) || [];
            } catch { return []; }
        }
        function setCart(cart) {
            localStorage.setItem("cart", JSON.stringify(cart));
        }
        function renderCartPage() {
            const cart = getCart();
            const body = document.getElementById("cartPageBody");
            const totalDiv = document.getElementById("cartPageTotal");
            if (!body || !totalDiv) return;
            if (cart.length === 0) {
                body.innerHTML = `
                    <div class="text-center py-5">
                        <div style="font-size: 4rem; margin-bottom: 1rem; opacity: 0.3;">🛒</div>
                        <h3 class="text-secondary mb-3">Your cart is empty</h3>
                        <p class="text-secondary mb-4">Add some delicious items from our menu!</p>
                        <a href="{{ route('menu') }}" class="btn btn-primary">Browse Menu</a>
                    </div>
                `;
                document.getElementById("cartSummary").style.display = "none";
                document.getElementById("payBtn").disabled = true;
                return;
            }
            body.innerHTML = cart.map((i, idx) => `
        <div class="cart-item">
          <img src="${i.img}" alt="${i.name}" style="width:120px;height:120px;object-fit:cover;border-radius:12px;">
          <div class="cart-item-info">
            <h5 class="mb-2" style="color: #f5f5f5;">${i.name}</h5>
            <p class="text-secondary mb-3" style="font-size: 0.9rem;">${i.desc || 'Delicious food item'}</p>
            <div class="d-flex align-items-center gap-3">
              <label for="qty${idx}" class="mb-0" style="color: #8b949e;">Quantity:</label>
              <div class="cart-item-controls">
                <button class="quantity-btn" onclick="updateQty(${idx}, -1)">-</button>
                <input type="number" min="1" max="99" id="qty${idx}" value="${i.qty}" 
                       class="form-control" style="width:70px;text-align:center;display:inline-block;" 
                       data-idx="${idx}" onchange="updateQtyInput(${idx}, this.value)">
                <button class="quantity-btn" onclick="updateQty(${idx}, 1)">+</button>
              </div>
            </div>
          </div>
          <div class="text-end">
            <div class="mb-2" style="color: #8b949e; font-size: 0.9rem;">RS${i.price.toFixed(2)} each</div>
            <div style="font-size: 1.5rem; font-weight: 700; color: #06b6d4;">RS${(i.price * i.qty).toFixed(2)}</div>
            <button onclick="removeItem(${idx})" class="btn btn-sm mt-2" style="background: #ef4444; color: white; margin-top: 0.5rem !important;">Remove</button>
          </div>
        </div>
      `).join("");
            const total = cart.reduce((sum, i) => sum + i.price * i.qty, 0);
            totalDiv.textContent = `RS${total.toFixed(2)}`;
            document.getElementById("cartSummary").style.display = "block";
            document.getElementById("payBtn").disabled = false;
            
            // Add remove and update functions
            window.removeItem = function(idx) {
                cart.splice(idx, 1);
                setCart(cart);
                renderCartPage();
            };
            
            window.updateQty = function(idx, change) {
                cart[idx].qty = Math.max(1, Math.min(99, cart[idx].qty + change));
                setCart(cart);
                renderCartPage();
            };
            
            window.updateQtyInput = function(idx, val) {
                let qty = parseInt(val) || 1;
                qty = Math.max(1, Math.min(99, qty));
                cart[idx].qty = qty;
                setCart(cart);
                renderCartPage();
            };
            // Quantity change handler
            cart.forEach((i, idx) => {
                document.getElementById(`qty${idx}`).addEventListener("change", function (e) {
                    let val = parseInt(e.target.value, 10);
                    if (isNaN(val) || val < 1) val = 1;
                    cart[idx].qty = val;
                    setCart(cart);
                    renderCartPage();
                });
            });
        }
        // Sync cart from app.js global CART if present
        document.addEventListener("DOMContentLoaded", () => {
            // Footer year
            const y = document.getElementById("year");
            if (y) y.textContent = new Date().getFullYear();
            
            // Sync cart: check both window.CART and localStorage
            let cart = [];
            try {
                // First try to get from localStorage
                const savedCart = localStorage.getItem("cart");
                if (savedCart) {
                    cart = JSON.parse(savedCart);
                    console.log('Cart loaded from localStorage:', cart.length, 'items');
                }
                
                // If window.CART exists and is different, use it
                if (window.CART && Array.isArray(window.CART) && window.CART.length > 0) {
                    cart = window.CART;
                    localStorage.setItem("cart", JSON.stringify(cart));
                    console.log('Cart synced from window.CART:', cart.length, 'items');
                }
            } catch (e) {
                console.error('Error loading cart:', e);
                cart = [];
            }
            
            // Ensure cart is saved
            if (cart.length > 0) {
                localStorage.setItem("cart", JSON.stringify(cart));
            }
            
            renderCartPage();
            
            // Navigate to checkout page (cart is persisted in localStorage)
            document.getElementById("payBtn").addEventListener("click", function () {
                window.location.href = "{{ route('checkout') }}";
            });
        });
    </script>
</body>

</html>

