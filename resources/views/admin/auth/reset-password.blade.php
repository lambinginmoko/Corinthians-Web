<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet" />
    
    <style>
        :root {
            --cream: #FAF9EE;
            --sage: #3E5F44;
            --dark-sage: #2A4030;
            --light-sage: #4A6B50;
            --accent-sage: #5A7B60;
            --accent-red: #B85450;
            --dark-red: #A13D39;
            --warm-cream: #F8F6F0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(180deg, var(--cream) 0%, var(--warm-cream) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            padding: 0 1rem;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(62, 95, 68, 0.1);
            border-radius: 1.25rem;
            padding: 2.5rem;
            box-shadow: 0 8px 24px rgba(62, 95, 68, 0.12);
            transition: all 0.3s ease;
        }

        .login-card:hover {
            box-shadow: 0 12px 32px rgba(62, 95, 68, 0.16);
        }

        .logo-container {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo {
            width: 4rem;
            height: 4rem;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid rgba(62, 95, 68, 0.1);
            transition: all 0.3s ease;
        }

        .logo:hover {
            border-color: var(--sage);
            transform: scale(1.05);
        }

        .login-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--sage);
            text-align: center;
            margin-bottom: 1rem;
            letter-spacing: -0.025em;
        }

        .login-subtitle {
            font-size: 0.875rem;
            color: #6b7280;
            text-align: center;
            margin-bottom: 2rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group:last-of-type {
            margin-bottom: 2rem;
        }

        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--sage);
            margin-bottom: 0.5rem;
        }

        .form-input {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 1.5px solid #e5e7eb;
            border-radius: 0.75rem;
            font-size: 0.875rem;
            color: #374151;
            background: white;
            transition: all 0.2s ease;
            font-family: inherit;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--sage);
            box-shadow: 0 0 0 3px rgba(62, 95, 68, 0.1);
        }

        .form-input.error {
            border-color: var(--accent-red);
            box-shadow: 0 0 0 3px rgba(184, 84, 80, 0.1);
        }

        .btn-login {
            width: 100%;
            padding: 0.875rem 1rem;
            background: var(--sage);
            color: white;
            border: none;
            border-radius: 0.75rem;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: inherit;
        }

        .btn-login:hover {
            background: var(--dark-sage);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(62, 95, 68, 0.3);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .back-link {
            text-align: center;
            margin-top: 1.5rem;
        }

        .back-link a {
            color: var(--sage);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .back-link a:hover {
            color: var(--dark-sage);
            text-decoration: underline;
        }

        .alert {
            padding: 1rem;
            border-radius: 0.75rem;
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .alert-success {
            background: rgba(220, 252, 231, 0.8);
            color: #166534;
            border: 1px solid rgba(34, 197, 94, 0.2);
        }

        .alert-error {
            background: rgba(254, 242, 242, 0.8);
            color: var(--dark-red);
            border: 1px solid rgba(184, 84, 80, 0.2);
        }

        .error-list {
            margin: 0;
            padding-left: 1.25rem;
        }

        .error-list li {
            margin-bottom: 0.25rem;
        }

        .error-list li:last-child {
            margin-bottom: 0;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Reset Password Card -->
        <div class="login-card">
            <!-- Logo -->
            <div class="logo-container">
                <img src="{{ asset('images/company-logo.jpg') }}" alt="Company Logo" class="logo">
            </div>

            <h2 class="login-title">Reset Password</h2>
            <p class="login-subtitle">Enter your new password below.</p>

            <!-- Status Message -->
            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="alert alert-error">
                    <ul class="error-list">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.reset-password') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email }}">

                <!-- Password -->
                <div class="form-group">
                    <label for="password" class="form-label">New Password</label>
                    <input id="password" 
                           type="password" 
                           name="password" 
                           required 
                           autofocus
                           class="form-input @error('password') error @enderror"
                           placeholder="Enter your new password">
                </div>

                <!-- Confirm Password -->
                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirm New Password</label>
                    <input id="password_confirmation" 
                           type="password" 
                           name="password_confirmation" 
                           required
                           class="form-input @error('password_confirmation') error @enderror"
                           placeholder="Confirm your new password">
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit" class="btn-login">
                        Reset Password
                    </button>
                </div>
            </form>

            <div class="back-link">
                <a href="{{ route('admin.login') }}">Back to Login</a>
            </div>
        </div>
    </div>
</body>
</html>
