<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Rider Login | AB's Fast Food</title>
    <link rel="stylesheet" href="{{ asset('styles.css') }}" />
    <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .rider-login-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }
        .rider-login-card {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            border: 2px solid #f59e0b;
            border-radius: 20px;
            padding: 3rem;
            max-width: 450px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(245, 158, 11, 0.3);
            position: relative;
            overflow: hidden;
        }
        .rider-login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #f59e0b, #fbbf24);
        }
        .rider-logo-container {
            text-align: center;
            margin-bottom: 2rem;
        }
        .rider-logo {
            font-size: 5rem;
            margin-bottom: 1rem;
            display: inline-block;
            filter: drop-shadow(0 0 25px rgba(245, 158, 11, 0.6));
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        .rider-login-card h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 2.25rem;
            font-weight: 800;
            text-align: center;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, #f59e0b, #fbbf24);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -1px;
        }
        .rider-login-card p.subtitle {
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
            border-color: #f59e0b;
            box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.15), 0 4px 16px rgba(0, 0, 0, 0.3);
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
        .btn-rider {
            width: 100%;
            padding: 1rem;
            border-radius: 12px;
            background: linear-gradient(135deg, #f59e0b, #fbbf24);
            color: white;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            font-size: 1.05rem;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 24px rgba(245, 158, 11, 0.4);
            letter-spacing: -0.1px;
        }
        .btn-rider:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 32px rgba(245, 158, 11, 0.5);
            background: linear-gradient(135deg, #fbbf24, #fcd34d);
        }
        .back-link {
            text-align: center;
            margin-top: 1.5rem;
            font-family: 'Inter', sans-serif;
            font-size: 0.95rem;
            color: #94a3b8;
        }
        .back-link a {
            color: #fbbf24;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }
        .back-link a:hover {
            color: #fcd34d;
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

    <main class="rider-login-container">
        <div class="rider-login-card">
            <div class="rider-logo-container">
                <div class="rider-logo">🚴‍♂️📦</div>
            </div>
            <h1>Rider Login</h1>
            <p class="subtitle">Access your delivery dashboard</p>
            
            <form action="{{ route('rider.login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input id="email" type="email" name="email" placeholder="rider@example.com" required autofocus>
                    @error('email')<small class="error">{{ $message }}</small>@enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" placeholder="••••••••" required>
                    @error('password')<small class="error">{{ $message }}</small>@enderror
                </div>

                <button class="btn-rider" type="submit">🔐 Log In</button>
                
                <p class="back-link">Not a rider? <a href="{{ route('index') }}">Go to home</a></p>
            </form>
        </div>
    </main>
</body>
</html>

