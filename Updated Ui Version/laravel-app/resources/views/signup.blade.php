<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>AB's | Sign Up</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
  <link rel="stylesheet" href="{{ asset('styles.css') }}" />
</head>

<body>

  <header class="site-header">
    <div class="logo">🍴 AB's Fast Food</div>
    <nav class="nav">
      <a href="{{ route('index') }}">Home</a>
    </nav>
  </header>

  <main class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
        <div class="card bg-dark-custom border-custom p-4">
          <div class="text-center mb-4">
            <h1 class="h2 mb-2 text-light-custom" style="font-family: 'Poppins', sans-serif; font-size: 2rem; font-weight: 700; letter-spacing: -0.5px;">Create Account</h1>
            <p class="text-secondary" style="font-family: 'Inter', sans-serif; font-weight: 400; letter-spacing: -0.1px;">Join us for delicious food!</p>
          </div>
          
          <form id="signupForm" novalidate>
            <div class="mb-3">
              <label for="signupName" class="form-label text-light-custom">Full Name</label>
              <input id="signupName" type="text" class="form-control" placeholder="Your Name" required />
              <small class="error text-danger" data-error-for="signupName"></small>
            </div>

            <div class="mb-3">
              <label for="signupEmail" class="form-label text-light-custom">Email Address</label>
              <input id="signupEmail" type="email" class="form-control" placeholder="you@example.com" required />
              <small class="error text-danger" data-error-for="signupEmail"></small>
            </div>

            <div class="mb-3">
              <label for="signupPassword" class="form-label text-light-custom">Password</label>
              <input id="signupPassword" type="password" class="form-control" placeholder="Min 6 characters" minlength="6" required />
              <small class="error text-danger" data-error-for="signupPassword"></small>
            </div>

            <div class="mb-4">
              <label for="signupConfirm" class="form-label text-light-custom">Confirm Password</label>
              <input id="signupConfirm" type="password" class="form-control" placeholder="Repeat password" minlength="6" required />
              <small class="error text-danger" data-error-for="signupConfirm"></small>
            </div>

            <button class="btn btn-primary w-100 py-2 mb-3" type="submit">
              <span>✨</span> Sign Up
            </button>
            
            <p class="text-center text-secondary mb-0">
              Already have an account? <a href="{{ route('login') }}" style="color: #06b6d4; text-decoration: none;">Log in</a>
            </p>
          </form>
        </div>
      </div>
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
        alert('Supabase library failed to load. Please refresh the page.');
        return;
      }
      
      let supabase;
      try {
        supabase = window.supabase.createClient(SUPABASE_URL, SUPABASE_ANON_KEY);
        console.log('Supabase client created successfully');
        
        // Test the connection by checking auth
        supabase.auth.getSession().then(({ data, error }) => {
          if (error) {
            console.warn('Supabase connection test error:', error);
          } else {
            console.log('Supabase connection test successful');
          }
        });
      } catch (err) {
        console.error('Failed to create Supabase client:', err);
        alert('Failed to connect to Supabase. Please check your configuration.');
        return;
      }

      const signupForm = document.getElementById('signupForm');
      if (!signupForm) {
        console.error('Signup form not found');
        return;
      }

      signupForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const name = document.getElementById('signupName').value;
        const email = document.getElementById('signupEmail').value;
        const password = document.getElementById('signupPassword').value;
        const confirmPassword = document.getElementById('signupConfirm').value;
        const submitBtn = signupForm.querySelector('button[type="submit"]');
        
        // Clear previous errors
        document.querySelectorAll('.error').forEach(el => {
          el.textContent = '';
          el.style.display = 'none';
        });

        // Validate password match
        if (password !== confirmPassword) {
          const errorEl = document.querySelector('[data-error-for="signupConfirm"]');
          if (errorEl) {
            errorEl.textContent = 'Passwords do not match';
            errorEl.style.display = 'block';
          }
          return;
        }

        // Disable button during submission
        if (submitBtn) {
          submitBtn.disabled = true;
          submitBtn.textContent = 'Creating account...';
        }

        try {
          console.log('Attempting to sign up:', email);
          
          // First, try to sign up
          const { data, error } = await supabase.auth.signUp({
            email: email.trim(),
            password: password,
            options: {
              data: {
                full_name: name,
              }
            }
          });

          console.log('Signup response:', { data, error });
          console.log('User data:', data?.user);
          console.log('Session data:', data?.session);

          // Check if there's an error
          if (error) {
            console.error('Signup error details:', {
              message: error.message,
              status: error.status,
              name: error.name
            });
            
            // Check if it's an API key or connection error
            if (error.message && (error.message.includes('Invalid API key') || error.message.includes('JWT') || error.status === 401)) {
              alert('Supabase API key error. Please check your Supabase configuration. Error: ' + error.message);
              throw new Error('Invalid Supabase API key. Please check your project settings.');
            }
            
            // Check if user already exists
            if (error.message && (error.message.includes('already registered') || error.message.includes('already exists') || error.message.includes('User already registered'))) {
              // User exists, try to sign in instead
              const { data: signInData, error: signInError } = await supabase.auth.signInWithPassword({
                email: email.trim(),
                password: password,
              });
              
              if (!signInError && signInData.session) {
                const sessionData = {
                  access_token: signInData.session.access_token,
                  refresh_token: signInData.session.refresh_token,
                  expires_at: signInData.session.expires_at,
                  user: signInData.session.user
                };
                localStorage.setItem('supabase_session', JSON.stringify(sessionData));
                window.location.href = '{{ route("index") }}';
                return;
              }
            }
            
            // If error is about email confirmation but user was created, try to sign in
            if (error.message && (error.message.includes('confirmation email') || error.message.includes('email'))) {
              // Wait a moment for user to be created, then try to sign in
              console.log('Email confirmation error, attempting sign in...');
              await new Promise(resolve => setTimeout(resolve, 1500));
              
              const { data: signInData, error: signInError } = await supabase.auth.signInWithPassword({
                email: email.trim(),
                password: password,
              });
              
              console.log('Sign in after email error:', { signInData, signInError });
              
              if (!signInError && signInData.session) {
                const sessionData = {
                  access_token: signInData.session.access_token,
                  refresh_token: signInData.session.refresh_token,
                  expires_at: signInData.session.expires_at,
                  user: signInData.session.user
                };
                localStorage.setItem('supabase_session', JSON.stringify(sessionData));
                window.location.href = '{{ route("index") }}';
                return;
              } else {
                // User might have been created, redirect to login
                alert('Account may have been created. Please try logging in.');
                window.location.href = '{{ route("login") }}';
                return;
              }
            }
            throw error;
          }

          // Check if user was created
          if (data.user) {
            console.log('User created:', data.user.id);
            
            // If we have a session, use it
            if (data.session) {
              console.log('Session available, storing...');
              const sessionData = {
                access_token: data.session.access_token,
                refresh_token: data.session.refresh_token,
                expires_at: data.session.expires_at,
                user: data.session.user
              };
              localStorage.setItem('supabase_session', JSON.stringify(sessionData));
              window.location.href = '{{ route("index") }}';
              return;
            }
            
            // No session - try to sign in immediately (email confirmation might be disabled)
            console.log('No session, attempting sign in...');
            await new Promise(resolve => setTimeout(resolve, 1000));
            
            const { data: signInData, error: signInError } = await supabase.auth.signInWithPassword({
              email: email.trim(),
              password: password,
            });
            
            console.log('Sign in result:', { signInData, signInError });
            
            if (!signInError && signInData.session) {
              const sessionData = {
                access_token: signInData.session.access_token,
                refresh_token: signInData.session.refresh_token,
                expires_at: signInData.session.expires_at,
                user: signInData.session.user
              };
              localStorage.setItem('supabase_session', JSON.stringify(sessionData));
              window.location.href = '{{ route("index") }}';
            } else {
              alert('Account created! Please log in with your credentials.');
              window.location.href = '{{ route("login") }}';
            }
          } else {
            throw new Error('Failed to create account. User data not returned.');
          }
        } catch (error) {
          console.error('Signup catch error:', error);
          const errorEl = document.querySelector('[data-error-for="signupEmail"]');
          if (errorEl) {
            // Show user-friendly error messages
            let errorMessage = error.message || 'Sign up failed. Please try again.';
            
            // Handle specific error cases
            if (errorMessage.includes('already registered') || errorMessage.includes('already exists')) {
              errorMessage = 'This email is already registered. Please log in instead.';
            } else if (errorMessage.includes('Invalid email') || errorMessage.includes('valid email')) {
              errorMessage = 'Please enter a valid email address.';
            } else if (errorMessage.includes('Password') || errorMessage.includes('password')) {
              errorMessage = 'Password must be at least 6 characters long.';
            } else if (errorMessage.includes('confirmation email')) {
              errorMessage = 'Account may have been created. Please try logging in.';
            }
            
            errorEl.textContent = errorMessage;
            errorEl.style.display = 'block';
          }
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Sign Up';
          }
        }
      });
    });
  </script>
  <script src="{{ asset('app.js') }}" defer></script>
</body>

</html>

