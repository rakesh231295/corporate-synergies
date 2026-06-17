<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Corporate Synergies</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --navy:#0c1e36; --gold:#c8943e; --gold-light:#ddb96c; }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(160deg, #070f1c 0%, #0c1e36 50%, #152e4d 100%);
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
        }
        .login-card {
            background: white; border-radius: 24px; padding: 48px 44px;
            width: 100%; max-width: 440px; box-shadow: 0 32px 80px rgba(0,0,0,0.4);
        }
        .login-logo { text-align: center; margin-bottom: 32px; }
        .login-logo img { height: 44px; }
        .login-title { font-size: 1.35rem; font-weight: 700; color: var(--navy); margin-bottom: 4px; }
        .login-sub { color: #5a6e7e; font-size: 0.85rem; margin-bottom: 32px; }
        .form-group { margin-bottom: 18px; }
        label { display: block; font-size: 0.8rem; font-weight: 600; color: var(--navy); margin-bottom: 6px; }
        input {
            width: 100%; padding: 12px 16px; border: 1.5px solid #e2e8f0;
            border-radius: 12px; font-family: 'Poppins', sans-serif;
            font-size: 0.9rem; outline: none; transition: border-color 0.2s;
        }
        input:focus { border-color: var(--gold); box-shadow: 0 0 0 3px rgba(200,148,62,0.1); }
        .form-check { display: flex; align-items: center; gap: 8px; margin-bottom: 24px; }
        .form-check input { width: auto; }
        .form-check label { font-size: 0.82rem; color: #5a6e7e; margin: 0; }
        .btn-login {
            width: 100%; padding: 13px; border-radius: 12px; border: none;
            background: linear-gradient(135deg, var(--gold), #b07a2a); color: white;
            font-family: 'Poppins', sans-serif; font-size: 0.95rem; font-weight: 700;
            cursor: pointer; transition: all 0.2s; letter-spacing: 0.02em;
        }
        .btn-login:hover { filter: brightness(1.08); transform: translateY(-1px); }
        .error-msg { color: #c53030; font-size: 0.8rem; margin-top: 4px; }
        .alert-error { background: #fff5f5; color: #9b2c2c; border: 1px solid #feb2b2; padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; font-size: 0.85rem; }
        .login-footer { text-align: center; margin-top: 24px; color: #a0aec0; font-size: 0.75rem; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-logo">
            <img src="{{ asset('../../img/Mohit-Logo-2-300x86.png') }}" alt="Corporate Synergies">
        </div>
        <div class="login-title">Admin Panel</div>
        <div class="login-sub">Sign in to manage your website content</div>

        @if($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="admin@corporatesynergies.in" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>
            <div class="form-check">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Remember me</label>
            </div>
            <button type="submit" class="btn-login">Sign In</button>
        </form>

        <div class="login-footer">Corporate Synergies &copy; {{ date('Y') }}</div>
    </div>
</body>
</html>
