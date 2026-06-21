<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>AB's Food | Login</title>
  <link rel="stylesheet" href="{{ asset('styles.css') }}" />
  <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .login-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }
        .login-card {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            border: 2px solid #06b6d4;
            border-radius: 20px;
            padding: 3rem;
            max-width: 450px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(6, 182, 212, 0.3);
            position: relative;
            overflow: hidden;
        }
        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #06b6d4, #3b82f6);
        }
        .logo-container {
            text-align: center;
            margin-bottom: 2rem;
        }
        .login-logo {
            font-size: 5rem;
            margin-bottom: 1rem;
            display: inline-block;
            filter: drop-shadow(0 0 25px rgba(6, 182, 212, 0.6));
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        .login-card h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 2.25rem;
            font-weight: 800;
            text-align: center;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, #06b6d4, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -1px;
        }
        .login-card p.subtitle {
            text-align: center;
            color: #cbd5e1;
            font-family: 'Inter', sans-serif;
            font-size: 1.05rem;
            margin-bottom: 2rem;
            letter-spacing: -0.1px;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.75rem;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            color: #f8fafc;
            font-size: 0.95rem;
            letter-spacing: -0.2px;
        }
        .form-group input {
            width: 100%;
            padding: 0.875rem 1.25rem;
            border-radius: 12px;
            border: 2px solid #334155;
            background: #0f172a;
            color: #f8fafc;
            font-size: 1rem;
            font-family: 'Inter', sans-serif;
            font-weight: 400;
            letter-spacing: -0.1px;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }
        .form-group input:focus {
            outline: none;
            border-color: #06b6d4;
            box-shadow: 0 0 0 4px rgba(6, 182, 212, 0.15), 0 4px 16px rgba(0, 0, 0, 0.3);
            background: #0f172a;
            transform: translateY(-2px);
        }
        .form-group input::placeholder {
            color: #64748b;
        }
        .error {
            display: block;
            margin-top: 0.5rem;
            color: #ef4444;
            font-size: 0.875rem;
            font-family: 'Inter', sans-serif;
        }
        .btn-login {
            width: 100%;
            padding: 1rem;
            border-radius: 12px;
            background: linear-gradient(135deg, #06b6d4, #3b82f6);
            color: white;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            font-size: 1.05rem;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 24px rgba(6, 182, 212, 0.4);
            letter-spacing: -0.1px;
        }
        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 32px rgba(6, 182, 212, 0.5);
            background: linear-gradient(135deg, #22d3ee, #60a5fa);
        }
        .back-link {
            text-align: center;
            margin-top: 1.5rem;
            font-family: 'Inter', sans-serif;
            font-size: 0.95rem;
            color: #94a3b8;
        }
        .back-link a {
            color: #06b6d4;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }
        .back-link a:hover {
            color: #22d3ee;
        }
    </style>
</head>

<body>

  <header class="site-header">
    <div class="logo">🍴 AB's Fast Food</div>
    <nav class="nav">
      <a href="{{ route('index') }}">Home</a>
    </nav>
  </header>

  <main class="login-container">
    <div class="login-card">
      <div class="logo-container">
        <div class="login-logo">👤</div>
      </div>
      <h1>Welcome Back!</h1>
      <p class="subtitle">Sign in to your account</p>
      
      <form id="loginForm" novalidate>
        <div class="form-group">
          <label for="loginEmail">Email Address</label>
          <input id="loginEmail" type="email" placeholder="you@example.com" required />
          <small class="error" data-error-for="loginEmail"></small>
        </div>

        <div class="form-group">
          <label for="loginPassword">Password</label>
          <input id="loginPassword" type="password" placeholder="••••••••" required minlength="6" />
          <small class="error" data-error-for="loginPassword"></small>
        </div>

        <button class="btn-login" type="submit">🔐 Log In</button>
        
        <p class="back-link">No account? <a href="{{ route('signup') }}">Create one</a></p>
      </form>
    </div>
  </main>

  <footer class="site-footer">
    <p>© <span id="year"></span> AB's Fast Food</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
  <script>
    // Wait for Supabase to load
    document.addEventListener('DOMContentLoaded', () => {
      const SUPABASE_URL = 'https://cgqpppfxcavmqyjlrvhs.supabase.co';
      const SUPABASE_ANON_KEY = 'sb_publishable_8g2Ojjl2-80D5MUBVjlvDw_g3HE2TUx';
      
      if (typeof window.supabase === 'undefined') {
        console.error('Supabase library not loaded');
        return;
      }
      
      const supabase = window.supabase.createClient(SUPABASE_URL, SUPABASE_ANON_KEY);

      const loginForm = document.getElementById('loginForm');
      if (!loginForm) return;

      loginForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const email = document.getElementById('loginEmail').value.trim();
        const password = document.getElementById('loginPassword').value;
        const errorEl = document.querySelector('[data-error-for="loginEmail"]');
        const submitBtn = loginForm.querySelector('button[type="submit"]');
        
        // Disable button during submission
        if (submitBtn) {
          submitBtn.disabled = true;
          submitBtn.textContent = 'Logging in...';
        }
        
        // Clear previous errors
        if (errorEl) {
          errorEl.textContent = '';
          errorEl.style.display = 'none';
        }
        
        try {
          console.log('Attempting login for:', email);
          
          const { data, error } = await supabase.auth.signInWithPassword({
            email: email,
            password: password,
          });

          console.log('Login response:', { data, error });

          if (error) {
            console.error('Login error details:', {
              message: error.message,
              status: error.status,
              name: error.name
            });
            
            // Check if it's an API key or connection error
            if (error.message && (error.message.includes('Invalid API key') || error.message.includes('JWT') || error.status === 401)) {
              alert('Supabase API key error. Please check your Supabase configuration.');
              throw new Error('Invalid Supabase API key. Please check your project settings.');
            }
            
            throw error;
          }

          // Store session in localStorage
          if (data.session) {
            console.log('Login successful, storing session');
            const sessionData = {
              access_token: data.session.access_token,
              refresh_token: data.session.refresh_token,
              expires_at: data.session.expires_at,
              user: data.session.user
            };
            localStorage.setItem('supabase_session', JSON.stringify(sessionData));
            console.log('Session stored, redirecting...');
            
            // Get redirect URL from query parameter or default to home
            const redirectUrl = new URLSearchParams(window.location.search).get('redirect') || '{{ route("index") }}';
            console.log('Redirecting to:', redirectUrl);
            
            // Use replace to avoid back button issues
            window.location.replace(redirectUrl);
          } else {
            throw new Error('No session received. Please try again.');
          }
        } catch (error) {
          console.error('Login catch error:', error);
          if (errorEl) {
            let errorMessage = error.message || 'Login failed. Please check your credentials and try again.';
            if (errorMessage.includes('Invalid login credentials') || errorMessage.includes('invalid') || errorMessage.includes('credentials')) {
              errorMessage = 'Invalid email or password. Please check your credentials and try again.';
            }
            errorEl.textContent = errorMessage;
            errorEl.style.display = 'block';
          }
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Log In';
          }
        }
      });
    });
  </script>
  <script src="{{ asset('app.js') }}" defer></script>
</body>

</html>

