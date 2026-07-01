<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>AB's | Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
  <link rel="stylesheet" href="{{ asset('styles.css') }}">
  <style>
    /* Professional color scheme overrides */
    body {
      background: #0f172a;
      color: #f1f5f9;
    }
    .bg-dark-custom {
      background: #1e293b !important;
    }
    .text-light-custom {
      color: #f1f5f9 !important;
    }
    .border-custom {
      border-color: #334155 !important;
    }
    .review-card {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      background: #1e293b;
      border: 1px solid #334155;
    }
    .review-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 40px rgba(22, 163, 74, 0.25);
      border-color: #06b6d4 !important;
      background: #334155;
    }
    .text-primary {
      color: #06b6d4 !important;
    }
    .text-secondary {
      color: #94a3b8 !important;
    }
    @media (max-width: 768px) {
      .review-card:hover {
        transform: none;
      }
    }

    /* Welcome Modal Styles */
    .welcome-modal-content {
      background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
      border: 2px solid #06b6d4;
      border-radius: 24px;
      box-shadow: 0 20px 60px rgba(6, 182, 212, 0.3);
      overflow: hidden;
      animation: modalSlideIn 0.5s ease-out;
    }

    @keyframes modalSlideIn {
      from {
        opacity: 0;
        transform: translateY(-50px) scale(0.9);
      }
      to {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }

    .welcome-modal-body {
      padding: 3rem 2.5rem;
      text-align: center;
      position: relative;
    }

    .welcome-close-btn {
      position: absolute;
      top: 1rem;
      right: 1rem;
      background: rgba(6, 182, 212, 0.1);
      border: 1px solid #06b6d4;
      border-radius: 50%;
      width: 36px;
      height: 36px;
      opacity: 0.8;
      transition: all 0.3s ease;
      z-index: 10;
    }

    .welcome-close-btn:hover {
      opacity: 1;
      background: rgba(6, 182, 212, 0.2);
      transform: rotate(90deg);
    }

    .welcome-content {
      animation: contentFadeIn 0.6s ease-out 0.2s both;
    }

    @keyframes contentFadeIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .welcome-icon {
      margin-bottom: 1.5rem;
      animation: iconBounce 1s ease-out 0.4s both;
    }

    @keyframes iconBounce {
      0%, 100% {
        transform: translateY(0) scale(1);
      }
      50% {
        transform: translateY(-10px) scale(1.1);
      }
    }

    .welcome-emoji {
      font-size: 5rem;
      display: inline-block;
      filter: drop-shadow(0 4px 8px rgba(6, 182, 212, 0.3));
    }

    .welcome-title {
      font-family: 'Poppins', sans-serif;
      font-size: 2rem;
      font-weight: 700;
      background: linear-gradient(135deg, #06b6d4 0%, #3b82f6 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 1rem;
      letter-spacing: -0.5px;
    }

    .welcome-message {
      font-family: 'Inter', sans-serif;
      font-size: 1.1rem;
      color: #cbd5e1;
      line-height: 1.6;
      margin-bottom: 2rem;
      max-width: 500px;
      margin-left: auto;
      margin-right: auto;
    }

    .welcome-features {
      display: flex;
      justify-content: center;
      gap: 2rem;
      margin-bottom: 2rem;
      flex-wrap: wrap;
    }

    .welcome-feature-item {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 0.5rem;
      padding: 1rem;
      background: rgba(6, 182, 212, 0.1);
      border: 1px solid rgba(6, 182, 212, 0.2);
      border-radius: 12px;
      transition: all 0.3s ease;
      min-width: 120px;
    }

    .welcome-feature-item:hover {
      background: rgba(6, 182, 212, 0.2);
      border-color: #06b6d4;
      transform: translateY(-4px);
      box-shadow: 0 8px 20px rgba(6, 182, 212, 0.2);
    }

    .feature-icon {
      font-size: 2rem;
      margin-bottom: 0.25rem;
    }

    .welcome-feature-item span:last-child {
      font-family: 'Inter', sans-serif;
      font-size: 0.9rem;
      font-weight: 600;
      color: #e2e8f0;
    }

    .welcome-btn {
      background: linear-gradient(135deg, #06b6d4 0%, #3b82f6 100%);
      border: none;
      color: white;
      padding: 1rem 2.5rem;
      font-size: 1.1rem;
      font-weight: 600;
      font-family: 'Inter', sans-serif;
      border-radius: 12px;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      gap: 0.75rem;
      box-shadow: 0 4px 15px rgba(6, 182, 212, 0.3);
      position: relative;
      overflow: hidden;
    }

    .welcome-btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: left 0.5s ease;
    }

    .welcome-btn:hover::before {
      left: 100%;
    }

    .welcome-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(6, 182, 212, 0.4);
    }

    .welcome-btn:active {
      transform: translateY(0);
    }

    .btn-arrow {
      font-size: 1.2rem;
      transition: transform 0.3s ease;
    }

    .welcome-btn:hover .btn-arrow {
      transform: translateX(4px);
    }

    .modal-backdrop {
      background: rgba(15, 23, 42, 0.8);
      backdrop-filter: blur(4px);
    }

    @media (max-width: 768px) {
      .welcome-modal-body {
        padding: 2rem 1.5rem;
      }

      .welcome-title {
        font-size: 1.5rem;
      }

      .welcome-message {
        font-size: 1rem;
      }

      .welcome-features {
        gap: 1rem;
      }

      .welcome-feature-item {
        min-width: 100px;
        padding: 0.75rem;
      }

      .welcome-emoji {
        font-size: 4rem;
      }
    }
  </style>
</head>

<body>

  <!-- HEADER START -->
  <header class="site-header">
    <div class="logo">🍴 AB's Fast Food</div>
    <nav class="nav" id="mainNav">
      <a href="{{ route('index') }}" class="active">Home</a>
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
  <!-- HEADER END -->

  <!-- HOME SECTION START -->
  <main class="home">
    <section class="hero">
      <h1>Explore Delicious Cuisines 🍽️</h1>
      <p style="font-weight: 400; letter-spacing: -0.2px;">Choose from a variety of global cuisines crafted with love and passion.</p>
      <a href="{{ route('menu') }}" class="btn btn-primary" style="font-weight: 600; letter-spacing: 0px;">Explore Menu</a>
    </section>

    <div class="text-center mb-5">
      <h2 class="section-title mb-3">Our Cuisines</h2>
      <p class="text-secondary" style="font-size: 1.15rem; font-weight: 400; letter-spacing: -0.1px; max-width: 700px; margin: 0 auto;">Explore diverse flavors from around the world</p>
    </div>

    <section class="cuisine-grid container">
      <!-- 1. Italian -->
      <div class="cuisine-card">
        <img src="https://rp-cms.imgix.net/wp-content/uploads/AdobeStock_513646998-scaled.jpeg" alt="Italian">
        <div class="cuisine-body">
          <h3>Italian</h3>
          <p>Famous for pizza, pasta, and rich sauces — a true comfort for your soul.</p>
          <a href="{{ route('menu') }}" class="btn btn-primary">Explore</a>
        </div>
      </div>

      <!-- 2. Chinese -->
      <div class="cuisine-card">
        <img src="https://images.unsplash.com/photo-1525755662778-989d0524087e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Chinese" onerror="this.src='https://images.unsplash.com/photo-1569718212165-3a8278d5f624?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'">
        <div class="cuisine-body">
          <h3>Chinese</h3>
          <p>Enjoy noodles, stir-fries, and bold flavors in every bite.</p>
          <a href="{{ route('menu') }}" class="btn btn-primary">Explore</a>
        </div>
      </div>

      <!-- 3. Mexican -->
      <div class="cuisine-card">
        <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=600&h=400&fit=crop" alt="Mexican">
        <div class="cuisine-body">
          <h3>Mexican</h3>
          <p>Spicy tacos, burritos, and nachos — bursting with color and zest.</p>
          <a href="{{ route('menu') }}" class="btn btn-primary">Explore</a>
        </div>
      </div>

      <!-- 4. Pakistani -->
      <div class="cuisine-card">
        <img src="https://royalmahal.co.uk/storage/2023/01/indian-restaurant-scaled-e1670322083921-1024x692.jpg" alt="Pakistani">
        <div class="cuisine-body">
          <h3>Pakistani</h3>
          <p>Aromatic curries, biryanis, and spices that awaken your senses.</p>
          <a href="{{ route('menu') }}" class="btn btn-primary">Explore</a>
        </div>
      </div>

      <!-- 5. American -->
      <div class="cuisine-card">
        <img src="https://images.unsplash.com/photo-1550547660-d9450f859349?w=600&h=400&fit=crop" alt="American">
        <div class="cuisine-body">
          <h3>American</h3>
          <p>Classic burgers, fries, and BBQ — hearty and full of flavor.</p>
          <a href="{{ route('menu') }}" class="btn btn-primary">Explore</a>
        </div>
      </div>

      <!-- 6. Arabian -->
      <div class="cuisine-card">
        <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600&h=400&fit=crop" alt="Arabian">
        <div class="cuisine-body">
          <h3>Arabian</h3>
          <p>Delicious kebabs, shawarma, and hummus with authentic Middle Eastern flavors.</p>
          <a href="{{ route('menu') }}" class="btn btn-primary">Explore</a>
        </div>
      </div>

      <!-- 7. Thai -->
      <div class="cuisine-card">
        <img src="https://images.unsplash.com/photo-1559314809-0d155014e29e?w=600&h=400&fit=crop" alt="Thai">
        <div class="cuisine-body">
          <h3>Thai</h3>
          <p>Sweet, sour, and spicy flavors in pad thai, curries, and tom yum soup.</p>
          <a href="{{ route('menu') }}" class="btn btn-primary">Explore</a>
        </div>
      </div>

      <!-- 8. Japanese -->
      <div class="cuisine-card">
        <img src="https://images.unsplash.com/photo-1579584425555-c3ce17fd4351?w=600&h=400&fit=crop" alt="Japanese">
        <div class="cuisine-body">
          <h3>Japanese</h3>
          <p>Fresh sushi, ramen, and teriyaki dishes with delicate, refined flavors.</p>
          <a href="{{ route('menu') }}" class="btn btn-primary">Explore</a>
        </div>
      </div>

      <!-- 9. Turkish -->
      <div class="cuisine-card">
        <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=600&h=400&fit=crop" alt="Turkish">
        <div class="cuisine-body">
          <h3>Turkish</h3>
          <p>Rich kebabs, baklava, and meze platters with Mediterranean influences.</p>
          <a href="{{ route('menu') }}" class="btn btn-primary">Explore</a>
        </div>
      </div>
    </section>

    <!-- Policies Section -->
    <section class="py-5 bg-dark-custom">
      <div class="container">
        <h2 class="text-center mb-5 text-light-custom fw-bold" style="font-family: 'Poppins', sans-serif; font-size: clamp(1.75rem, 3vw, 2.5rem); font-weight: 800; letter-spacing: -0.8px;">Our Policies</h2>
        <div class="row g-4">
          <div class="col-md-6 col-lg-3">
            <div class="card h-100 bg-dark-custom border-custom text-light-custom">
              <div class="card-body text-center">
                <div class="display-4 mb-3">🔒</div>
                <h5 class="card-title mb-3" style="font-family: 'Poppins', sans-serif; font-weight: 700; letter-spacing: -0.3px;">Privacy Policy</h5>
                <p class="card-text text-secondary" style="font-family: 'Inter', sans-serif; font-weight: 400; line-height: 1.7; letter-spacing: -0.1px;">We respect your privacy and protect your personal information. All customer data is securely stored and never shared with third parties.</p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="card h-100 bg-dark-custom border-custom text-light-custom">
              <div class="card-body text-center">
                <div class="display-4 mb-3">↩️</div>
                <h5 class="card-title mb-3" style="font-family: 'Poppins', sans-serif; font-weight: 700; letter-spacing: -0.3px;">Return & Refund</h5>
                <p class="card-text text-secondary" style="font-family: 'Inter', sans-serif; font-weight: 400; line-height: 1.7; letter-spacing: -0.1px;">Not satisfied? Contact us within 30 minutes of delivery for a full refund or replacement. Your satisfaction is our priority.</p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="card h-100 bg-dark-custom border-custom text-light-custom">
              <div class="card-body text-center">
                <div class="display-4 mb-3">🚚</div>
                <h5 class="card-title mb-3" style="font-family: 'Poppins', sans-serif; font-weight: 700; letter-spacing: -0.3px;">Delivery Policy</h5>
                <p class="card-text text-secondary" style="font-family: 'Inter', sans-serif; font-weight: 400; line-height: 1.7; letter-spacing: -0.1px;">Fast and reliable delivery within 30-45 minutes. Free delivery on orders above RS 500. Track your order in real-time.</p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="card h-100 bg-dark-custom border-custom text-light-custom">
              <div class="card-body text-center">
                <div class="display-4 mb-3">💳</div>
                <h5 class="card-title mb-3" style="font-family: 'Poppins', sans-serif; font-weight: 700; letter-spacing: -0.3px;">Payment Policy</h5>
                <p class="card-text text-secondary" style="font-family: 'Inter', sans-serif; font-weight: 400; line-height: 1.7; letter-spacing: -0.1px;">Secure payment options: Cash on Delivery or Card Payment. All transactions are encrypted and secure.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Founder Vision Section -->
    <section class="py-5">
      <div class="container">
        <h2 class="text-center mb-5 text-light-custom fw-bold" style="font-family: 'Poppins', sans-serif; font-size: clamp(1.75rem, 3vw, 2.5rem); font-weight: 800; letter-spacing: -0.8px;">Founder's Vision</h2>
        <div class="row justify-content-center">
          <div class="col-lg-10">
            <div class="card bg-dark-custom border-custom text-light-custom">
              <div class="card-body p-4 p-md-5">
                <h3 class="card-title mb-4 text-primary" style="font-family: 'Poppins', sans-serif; font-size: 1.75rem; font-weight: 700; letter-spacing: -0.5px;">Building a Culinary Legacy</h3>
                <p class="card-text mb-3 text-secondary" style="font-family: 'Inter', sans-serif; font-weight: 400; line-height: 1.75; letter-spacing: -0.1px; font-size: 1.05rem;">At AB's Fast Food, we believe that great food brings people together. Our journey started with a simple vision: to serve authentic, delicious meals that remind you of home, no matter where you are.</p>
                <p class="card-text mb-3 text-secondary" style="font-family: 'Inter', sans-serif; font-weight: 400; line-height: 1.75; letter-spacing: -0.1px; font-size: 1.05rem;">We source the finest ingredients, prepare each dish with care, and deliver it with a smile. Our commitment to quality, freshness, and customer satisfaction drives everything we do.</p>
                <p class="card-text mb-4 text-secondary" style="font-family: 'Inter', sans-serif; font-weight: 400; line-height: 1.75; letter-spacing: -0.1px; font-size: 1.05rem;">Join us in celebrating diverse flavors from around the world, one meal at a time.</p>
                <div class="text-end mt-4 pt-3 border-top border-custom">
                  <p class="mb-0 fw-bold text-light-custom">— AB's Fast Food Team</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Contact Section -->
    <section class="py-5 bg-dark-custom">
      <div class="container">
        <h2 class="text-center mb-5 text-light-custom fw-bold" style="font-family: 'Poppins', sans-serif; font-size: clamp(1.75rem, 3vw, 2.5rem); font-weight: 800; letter-spacing: -0.8px;">Get In Touch</h2>
        <div class="row g-4 justify-content-center">
          <div class="col-md-6 col-lg-4">
            <div class="card h-100 bg-dark-custom border-custom text-light-custom text-center">
              <div class="card-body p-4">
                <div class="display-4 mb-3">📞</div>
                <h5 class="card-title mb-2" style="font-family: 'Poppins', sans-serif; font-weight: 700; letter-spacing: -0.3px;">Phone</h5>
                <p class="card-text text-secondary mb-3" style="font-family: 'Inter', sans-serif; font-weight: 400; letter-spacing: -0.1px;">For orders and inquiries</p>
                <a href="tel:+923187654321" class="btn btn-outline-primary text-decoration-none">+92 318 765 4321</a>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="card h-100 bg-dark-custom border-custom text-light-custom text-center">
              <div class="card-body p-4">
                <div class="display-4 mb-3">📧</div>
                <h5 class="card-title mb-2" style="font-family: 'Poppins', sans-serif; font-weight: 700; letter-spacing: -0.3px;">Email</h5>
                <p class="card-text text-secondary mb-3" style="font-family: 'Inter', sans-serif; font-weight: 400; letter-spacing: -0.1px;">For general inquiries</p>
                <a href="mailto:info@absfastfood.com" class="btn btn-outline-primary text-decoration-none">info@absfastfood.com</a>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="card h-100 bg-dark-custom border-custom text-light-custom text-center">
              <div class="card-body p-4">
                <div class="display-4 mb-3">⏰</div>
                <h5 class="card-title mb-2" style="font-family: 'Poppins', sans-serif; font-weight: 700; letter-spacing: -0.3px;">Hours</h5>
                <p class="card-text text-secondary mb-3" style="font-family: 'Inter', sans-serif; font-weight: 400; letter-spacing: -0.1px;">We're here for you</p>
                <p class="text-light-custom fw-semibold mb-0" style="font-family: 'Inter', sans-serif; font-weight: 600; letter-spacing: -0.1px;">Mon - Sun: 10:00 AM - 11:00 PM</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Ratings & Reviews Section -->
    <section class="py-5" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="text-light-custom fw-bold mb-3" style="font-family: 'Poppins', sans-serif; font-size: clamp(2rem, 4vw, 2.75rem); font-weight: 800; letter-spacing: -1px;">What Our Customers Say</h2>
          <p class="text-secondary" style="font-family: 'Inter', sans-serif; font-size: 1.15rem; font-weight: 400; max-width:700px; margin:0 auto; letter-spacing: -0.1px; line-height: 1.7;">Real reviews from satisfied customers who love our food</p>
        </div>
        <div class="row g-4 justify-content-center">
          @php
            try {
              $visibleFeedbacks = \App\Models\Feedback::where('is_visible', true)
                ->where('is_approved', true)
                ->latest()
                ->take(6)
                ->get();
            } catch (\Exception $e) {
              $visibleFeedbacks = collect([]);
            }
          @endphp
          @forelse($visibleFeedbacks as $feedback)
          <div class="col-md-6 col-lg-4">
            <div class="card h-100 bg-dark-custom border-custom text-light-custom review-card" style="
              transition: transform 0.3s ease, box-shadow 0.3s ease;
              border: 1px solid #334155;
              border-radius: 16px;
              overflow: hidden;
            ">
              <div class="card-body p-4" style="position: relative;">
                <!-- Quote Icon -->
                <div style="position: absolute; top: 1rem; right: 1rem; opacity: 0.1; font-size: 3rem; color: #06b6d4;">"</div>
                
                <!-- Rating Stars -->
                <div class="mb-3" style="display: flex; gap: 0.25rem;">
                  @for($i = 0; $i < 5; $i++)
                    @if($i < $feedback->rating)
                      <span style="color: #fbbf24; font-size: 1.2rem; filter: drop-shadow(0 0 3px rgba(251, 191, 36, 0.5));">★</span>
                    @else
                      <span style="color: #6b7280; font-size: 1.2rem;">★</span>
                    @endif
                  @endfor
                </div>
                
                <!-- Feedback Text -->
                @if($feedback->feedback)
                <p class="card-text mb-4" style="
                  color: #c9d1d9;
                  font-size: 1rem;
                  line-height: 1.6;
                  font-style: italic;
                  position: relative;
                  z-index: 1;
                ">"{{ Str::limit($feedback->feedback, 150) }}"</p>
                @else
                <p class="card-text mb-4" style="color: #8b949e; font-style: italic;">No comment provided.</p>
                @endif
                
                <!-- Customer Info -->
                <div style="
                  display: flex;
                  align-items: center;
                  gap: 1rem;
                  padding-top: 1rem;
                  border-top: 1px solid #334155;
                  position: relative;
                  z-index: 1;
                ">
                  <div style="
                    width: 50px;
                    height: 50px;
                    border-radius: 50%;
                    background: linear-gradient(135deg, #06b6d4, #3b82f6);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-weight: bold;
                    font-size: 1.2rem;
                    color: white;
                    flex-shrink: 0;
                  ">
                    {{ strtoupper(substr($feedback->customer_name, 0, 1)) }}
                  </div>
                  <div style="flex: 1;">
                    <h6 class="mb-0" style="color: #f5f5f5; font-weight: 600;">{{ $feedback->customer_name }}</h6>
                    <small class="text-secondary">{{ $feedback->created_at->format('M d, Y') }}</small>
                  </div>
                </div>
              </div>
            </div>
          </div>
          @empty
          <div class="col-12">
            <div class="text-center py-5">
              <div style="font-size: 4rem; margin-bottom: 1rem; opacity: 0.3;">⭐</div>
              <p class="text-secondary" style="font-size: 1.1rem;">No reviews available yet. Be the first to review!</p>
            </div>
          </div>
          @endforelse
        </div>
      </div>
    </section>
  </main>
  <!-- HOME SECTION END -->

  <!-- Welcome Popup Modal -->
  <div class="modal fade" id="welcomeModal" tabindex="-1" aria-labelledby="welcomeModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content welcome-modal-content">
        <div class="modal-body welcome-modal-body">
          <button type="button" class="btn-close welcome-close-btn" data-bs-dismiss="modal" aria-label="Close"></button>
          <div class="welcome-content">
            <div class="welcome-icon">
              <span class="welcome-emoji">🍴</span>
            </div>
            <h2 class="welcome-title">Welcome to AB's Fast Food!</h2>
            <p class="welcome-message">Discover delicious cuisines from around the world, crafted with love and passion. Start your culinary journey with us today!</p>
            <div class="welcome-features">
              <div class="welcome-feature-item">
                <span class="feature-icon">✨</span>
                <span>Fresh Ingredients</span>
              </div>
              <div class="welcome-feature-item">
                <span class="feature-icon">🚀</span>
                <span>Fast Delivery</span>
              </div>
              <div class="welcome-feature-item">
                <span class="feature-icon">🎯</span>
                <span>Best Quality</span>
              </div>
            </div>
            <button type="button" class="btn welcome-btn" data-bs-dismiss="modal">
              <span>Get Started</span>
              <span class="btn-arrow">→</span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <footer class="site-footer">
    <p>© <span id="year"></span> AB's Fast Food</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
  <script src="{{ asset('auth-check.js') }}"></script>
  <script src="{{ asset('app.js') }}"></script>
  <script>
    // Show welcome modal on page load
    document.addEventListener('DOMContentLoaded', function() {
      // Check if user has seen the welcome message before (optional - remove if you want to show every time)
      const hasSeenWelcome = localStorage.getItem('hasSeenWelcome');
      
      if (!hasSeenWelcome) {
        // Small delay for better UX
        setTimeout(function() {
          const welcomeModal = new bootstrap.Modal(document.getElementById('welcomeModal'), {
            backdrop: 'static',
            keyboard: false
          });
          welcomeModal.show();
          
          // Mark as seen
          localStorage.setItem('hasSeenWelcome', 'true');
        }, 500);
      }
    });
  </script>
</body>

</html>

