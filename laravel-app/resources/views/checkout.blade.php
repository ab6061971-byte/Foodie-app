<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AB's | Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('styles.css') }}" />
    <style>
        /* Minimal extra styles for checkout layout */
        .checkout-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1rem
        }

        @media(min-width:900px) {
            .checkout-grid {
                grid-template-columns: 1fr 360px
            }
        }

        .summary .item {
            display: flex;
            gap: .75rem;
            align-items: center;
            margin-bottom: .75rem
        }

        .summary .item img {
            width: 72px;
            height: 72px;
            object-fit: cover;
            border-radius: 8px
        }

        .pay-form label {
            display: block;
            margin: .5rem 0 .25rem
        }

        .pay-form input {
            width: 100%;
            padding: .5rem;
            border-radius: 6px;
            border: 1px solid #30363d;
            background: #0f141a;
            color: #f5f5f5
        }

        .small-muted {
            color: #8b949e;
            font-size: .95rem
        }

        /* NEW: radio alignment fixes for payment method */
        .pay-form .radio-group {
            display: flex;
            gap: 1rem;
            align-items: center;
            margin: .25rem 0 .75rem;
        }

        .pay-form .radio {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            cursor: pointer;
            user-select: none;
        }

        .pay-form .radio input[type="radio"] {
            width: 16px;
            height: 16px;
            margin: 0;
            vertical-align: middle;
            accent-color: #58a6ff;
        }

        /* make inline block label text baseline-aligned with radio */
        .pay-form .radio span {
            line-height: 1;
            display: inline-block;
        }

        /* Order Success Popup Styles */
        .order-success-popup {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
            animation: fadeIn 0.3s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from {
                transform: translateY(50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .order-success-content {
            background: linear-gradient(135deg, #161b22 0%, #0d1117 100%);
            border: 2px solid #06b6d4;
            border-radius: 20px;
            padding: 3rem 2.5rem;
            text-align: center;
            max-width: 450px;
            width: 90%;
            box-shadow: 0 20px 60px rgba(6, 182, 212, 0.3);
            animation: slideUp 0.5s ease-out;
            position: relative;
            overflow: hidden;
        }

        .order-success-content::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #06b6d4, #3b82f6, #06b6d4);
            animation: shimmer 2s infinite;
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        .success-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #06b6d4, #3b82f6);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 3rem;
            color: white;
            font-weight: bold;
            animation: scaleIn 0.5s ease-out;
            box-shadow: 0 10px 30px rgba(6, 182, 212, 0.4);
        }

        @keyframes scaleIn {
            0% {
                transform: scale(0);
            }
            50% {
                transform: scale(1.1);
            }
            100% {
                transform: scale(1);
            }
        }

        .order-success-content h2 {
            color: #06b6d4;
            font-size: 1.8rem;
            margin: 0 0 0.5rem 0;
            font-weight: 700;
        }

        .order-success-content > p {
            color: #c9d1d9;
            font-size: 1.1rem;
            margin: 0 0 1.5rem 0;
        }

        .success-details {
            background: rgba(6, 182, 212, 0.1);
            border: 1px solid rgba(6, 182, 212, 0.3);
            border-radius: 12px;
            padding: 1rem;
            margin: 1.5rem 0;
            text-align: left;
        }

        .success-details p {
            color: #8b949e;
            margin: 0.5rem 0;
            font-size: 0.95rem;
        }

        .success-details strong {
            color: #c9d1d9;
            margin-right: 0.5rem;
        }

        .success-details span {
            color: #06b6d4;
            font-weight: 600;
        }

        .success-message {
            color: #8b949e;
            font-size: 0.9rem;
            margin-top: 1rem;
            font-style: italic;
        }

        @media (max-width: 600px) {
            .order-success-content {
                padding: 2rem 1.5rem;
            }
            .success-icon {
                width: 60px;
                height: 60px;
                font-size: 2.5rem;
            }
            .order-success-content h2 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body>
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

    <main class="container" style="padding:2rem 1rem;">
        <h1 class="menu-title">Checkout</h1>

        <div class="checkout-grid">
            <section class="card summary">
                <h2 style="margin-bottom:.75rem;">Order Summary</h2>
                <div id="orderItems"></div>
                <div id="orderTotal" style="margin-top:1rem;font-weight:700;"></div>
                <p class="small-muted" style="margin-top:.5rem;">You can change quantities in the Cart page before
                    proceeding.</p>
            </section>

            <aside class="card pay-form">
                <h2 style="margin-bottom:.5rem;">Payment Details</h2>
                <form id="checkoutForm" novalidate>

                    <!-- name, address, phone -->
                    <label for="payerName">Full name</label>
                    <input id="payerName" type="text" placeholder="Full name" required />

                    <!-- Order Type -->
                    <div style="margin:.6rem 0;">
                        <label style="display:block;margin-bottom:.25rem;">Order Type</label>
                        <div class="radio-group">
                            <label class="radio">
                                <input type="radio" name="orderType" value="takeaway" checked>
                                <span>Takeaway</span>
                            </label>
                            <label class="radio">
                                <input type="radio" name="orderType" value="delivery" id="deliveryOption">
                                <span>Delivery</span>
                            </label>
                        </div>
                        <div id="deliveryUnavailableMsg" style="display:none;color:#ef4444;font-size:0.85rem;margin-top:0.5rem;">
                            ⚠️ Delivery is currently unavailable. No riders available.
                        </div>
                    </div>

                    <div id="addressSection">
                        <label for="address">Delivery Address</label>
                        <input id="address" type="text" placeholder="Street, city, postal code" />
                    </div>

                    <label for="phone">Phone number</label>
                    <input id="phone" type="tel" inputmode="tel" placeholder="+923001234567" required />

                    <!-- payment method -->
                    <div style="margin:.6rem 0;">
                        <label style="display:block;margin-bottom:.25rem;">Payment method</label>

                        <!-- NEW: wrap labels in radio-group and use class "radio" -->
                        <div class="radio-group">
                            <label class="radio">
                                <input type="radio" name="payMethod" value="cod" checked>
                                <span>Cash on Delivery</span>
                            </label>

                            <label class="radio">
                                <input type="radio" name="payMethod" value="card">
                                <span>Card Pay</span>
                            </label>
                        </div>
                    </div>

                    <!-- card inputs -->
                    <label for="cardNumber">Card number</label>
                    <input id="cardNumber" type="text" inputmode="numeric" placeholder="1234 5678 9012 3456"
                        maxlength="19" />

                    <div style="display:flex;gap:0.5rem;margin-top:.5rem;">
                        <div style="flex:1;">
                            <label for="expiry">Expiry (MM/YY)</label>
                            <input id="expiry" type="text" placeholder="MM/YY" maxlength="5" />
                        </div>
                        <div style="width:120px;">
                            <label for="cvv">CVV</label>
                            <input id="cvv" type="password" inputmode="numeric" maxlength="4" placeholder="123" />
                        </div>
                    </div>

                    <button id="payNow" class="btn btn-primary" type="submit" style="margin-top:1rem;width:100%;">Pay
                        Now</button>
                </form>
                <div id="checkoutMsg" class="muted" style="margin-top:.75rem;"></div>
            </aside>
        </div>
    </main>

    <!-- Success Order Popup -->
    <div id="orderSuccessPopup" class="order-success-popup" style="display:none;">
        <div class="order-success-content">
            <div class="success-icon">✓</div>
            <h2>Order Placed Successfully!</h2>
            <p>Your order has been confirmed and is being prepared.</p>
            <div class="success-details">
                <p><strong>Order Type:</strong> <span id="successOrderType"></span></p>
                <p><strong>Payment Method:</strong> <span id="successPaymentMethod"></span></p>
            </div>
            <p class="success-message">You will be redirected shortly...</p>
        </div>
    </div>

    <footer class="site-footer">
        <p>© <span id="year"></span> AB's Fast Food</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script>
        // helper to read cart
        function getCart() { try { return JSON.parse(localStorage.getItem("cart")) || []; } catch { return []; } }
        function setCart(c) { localStorage.setItem("cart", JSON.stringify(c)); }

        function renderCheckout() {
            const cart = getCart();
            const container = document.getElementById("orderItems");
            const totalDiv = document.getElementById("orderTotal");
            if (!container || !totalDiv) return;
            if (cart.length === 0) {
                container.innerHTML = "<p>Your cart is empty.</p>";
                totalDiv.textContent = "";
                document.getElementById("checkoutForm").querySelectorAll("input,button").forEach(el => el.disabled = true);
                return;
            }
            container.innerHTML = cart.map(i => `
        <div class="item">
          <img src="${i.img}" alt="${i.name}">
          <div style="flex:1;">
            <div style="font-weight:700;">${i.name}</div>
            <div class="small-muted">${i.desc}</div>
            <div class="small-muted">Qty: ${i.qty}  •  RS${i.price.toFixed(2)} each</div>
          </div>
          <div style="font-weight:700;">RS${(i.price * i.qty).toFixed(2)}</div>
        </div>
      `).join("");
            const total = cart.reduce((s, i) => s + i.price * i.qty, 0);
            totalDiv.textContent = `Total: RS${total.toFixed(2)}`;
        }

        // validation helpers
        function cleanNumber(s) { return (s || '').replace(/\s+/g, ''); }
        function validCardNumber(num) { const n = cleanNumber(num); return /^\d{13,19}$/.test(n); }
        function validExpiry(exp) { return /^(0[1-9]|1[0-2])\/\d{2}$/.test(exp); }
        function validCVV(c) { return /^\d{3,4}$/.test(c); }
        function validPhone(p) { return /^\+?\d{7,15}$/.test((p || '').replace(/[\s\-()]/g, '')); }

        // Show order success popup
        function showOrderSuccessPopup(orderType, paymentMethod) {
            const popup = document.getElementById('orderSuccessPopup');
            const orderTypeSpan = document.getElementById('successOrderType');
            const paymentMethodSpan = document.getElementById('successPaymentMethod');
            
            if (popup && orderTypeSpan && paymentMethodSpan) {
                orderTypeSpan.textContent = orderType;
                paymentMethodSpan.textContent = paymentMethod;
                popup.style.display = 'flex';
                
                // Auto-hide after 5 seconds (but redirect will happen anyway)
                setTimeout(() => {
                    popup.style.display = 'none';
                }, 5000);
            }
        }

        document.addEventListener("DOMContentLoaded", () => {
            // footer year
            const y = document.getElementById("year");
            if (y) y.textContent = new Date().getFullYear();

            renderCheckout();

            const form = document.getElementById("checkoutForm");
            const msg = document.getElementById("checkoutMsg");
            const payMethodRadios = Array.from(document.querySelectorAll('input[name="payMethod"]'));
            const cardFields = [document.getElementById('cardNumber'), document.getElementById('expiry'), document.getElementById('cvv')];

            function updateCardFields() {
                const method = document.querySelector('input[name="payMethod"]:checked').value;
                const disable = method === 'cod';
                cardFields.forEach(f => { if (f) f.disabled = disable; f.style.opacity = disable ? '0.6' : '1'; });
                document.getElementById('payNow').textContent = disable ? 'Place Order (COD)' : 'Pay Now';
            }
            payMethodRadios.forEach(r => r.addEventListener('change', updateCardFields));
            updateCardFields();

            // Check delivery availability on page load
            fetch('/api/delivery-available')
                .then(response => response.json())
                .then(data => {
                    const deliveryOption = document.getElementById('deliveryOption');
                    const deliveryMsg = document.getElementById('deliveryUnavailableMsg');
                    if (!data.available) {
                        deliveryOption.disabled = true;
                        deliveryMsg.style.display = 'block';
                        // Force takeaway if delivery unavailable
                        document.querySelector('input[name="orderType"][value="takeaway"]').checked = true;
                        updateOrderType();
                    }
                })
                .catch(error => console.error('Error checking delivery:', error));

            // Handle order type change
            function updateOrderType() {
                const orderType = document.querySelector('input[name="orderType"]:checked').value;
                const addressSection = document.getElementById('addressSection');
                const addressInput = document.getElementById('address');
                
                if (orderType === 'delivery') {
                    addressSection.style.display = 'block';
                    addressInput.required = true;
                } else {
                    addressSection.style.display = 'none';
                    addressInput.required = false;
                }
            }
            
            document.querySelectorAll('input[name="orderType"]').forEach(radio => {
                radio.addEventListener('change', updateOrderType);
            });
            updateOrderType(); // Initial call

            form.addEventListener("submit", function (ev) {
                ev.preventDefault();
                msg.textContent = "";
                const name = document.getElementById("payerName").value.trim();
                const address = document.getElementById("address").value.trim();
                const phone = document.getElementById("phone").value.trim();
                const method = document.querySelector('input[name="payMethod"]:checked').value;
                const orderType = document.querySelector('input[name="orderType"]:checked').value;

                if (!name) { msg.textContent = "Please enter your name."; return; }
                if (orderType === 'delivery' && !address) { msg.textContent = "Please enter delivery address."; return; }
                if (!validPhone(phone)) { msg.textContent = "Please enter a valid phone number."; return; }
                
                // Check delivery availability if delivery selected
                if (orderType === 'delivery') {
                    fetch('/api/delivery-available')
                        .then(response => response.json())
                        .then(data => {
                            if (!data.available) {
                                msg.textContent = "Delivery is currently unavailable. Please select Takeaway.";
                                return;
                            }
                            proceedWithOrder();
                        })
                        .catch(error => {
                            console.error('Error checking delivery:', error);
                            proceedWithOrder(); // Proceed anyway if check fails
                        });
                } else {
                    proceedWithOrder();
                }
                
                function proceedWithOrder() {
                    const cart = getCart();
                    if (cart.length === 0) {
                        msg.textContent = "Your cart is empty.";
                        return;
                    }

                    // Get user email from Supabase session (only for linking order to user)
                    // Order will be stored in local Laravel database, not Supabase
                    let userEmail = "";
                    try {
                        const savedSession = localStorage.getItem('supabase_session');
                        if (savedSession) {
                            const sessionData = JSON.parse(savedSession);
                            if (sessionData.user && sessionData.user.email) {
                                userEmail = sessionData.user.email;
                            }
                        }
                    } catch (e) {
                        console.error('Error getting user email:', e);
                    }

                    // Order data to be stored in local Laravel database
                    const orderData = {
                    customer_name: name,
                    customer_email: userEmail, // Email from Supabase auth (for linking)
                    customer_phone: phone,
                    delivery_address: orderType === 'delivery' ? address : null,
                    payment_method: method,
                    order_type: orderType,
                    order_items: cart,
                    total_amount: cart.reduce((sum, i) => sum + i.price * i.qty, 0),
                };

                if (method === 'cod') {
                    msg.textContent = "Placing order...";
                    
                    fetch("{{ route('orders.store') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                        },
                        body: JSON.stringify(orderData)
                    })
                    .then(response => {
                        if (!response.ok) {
                            return response.json().then(err => {
                                throw new Error(err.message || 'Server error');
                            });
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            // Show success popup
                            showOrderSuccessPopup(orderType === 'takeaway' ? 'Takeaway' : 'Delivery', 'Cash on Delivery');
                            // Clear cart and redirect after 5 seconds
                            setTimeout(() => {
                                localStorage.removeItem("cart");
                                window.location.href = "{{ route('index') }}";
                            }, 5000);
                        } else {
                            msg.textContent = data.message || "Error placing order. Please try again.";
                            console.error('Order error:', data);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        msg.textContent = error.message || "Error placing order. Please try again.";
                    });
                        return;
                    }

                    const card = document.getElementById("cardNumber").value.trim();
                    const expiry = document.getElementById("expiry").value.trim();
                    const cvv = document.getElementById("cvv").value.trim();

                    if (!validCardNumber(card)) { msg.textContent = "Invalid card number."; return; }
                    if (!validExpiry(expiry)) { msg.textContent = "Invalid expiry format (MM/YY)."; return; }
                    if (!validCVV(cvv)) { msg.textContent = "Invalid CVV."; return; }

                    msg.textContent = "Processing payment...";
                    
                    fetch("{{ route('orders.store') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                        },
                        body: JSON.stringify(orderData)
                    })
                    .then(response => {
                        if (!response.ok) {
                            return response.json().then(err => {
                                throw new Error(err.message || 'Server error');
                            });
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            // Show success popup
                            showOrderSuccessPopup(orderType === 'takeaway' ? 'Takeaway' : 'Delivery', 'Card Payment');
                            // Clear cart and redirect after 5 seconds
                            setTimeout(() => {
                                localStorage.removeItem("cart");
                                window.location.href = "{{ route('index') }}";
                            }, 5000);
                        } else {
                            msg.textContent = data.message || "Error placing order. Please try again.";
                            console.error('Order error:', data);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        msg.textContent = error.message || "Error placing order. Please try again.";
                    });
                }
            });
        });
    </script>
</body>

</html>

