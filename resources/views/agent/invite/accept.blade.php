<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accept Invitation</title>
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
            margin-bottom: 2rem;
            letter-spacing: -0.025em;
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

        .form-input:disabled {
            background: #f3f4f6;
            color: #6b7280;
            cursor: not-allowed;
        }

        .btn-login {
            padding: 0.875rem 2rem;
            background: var(--sage);
            color: white;
            border: none;
            border-radius: 0.75rem;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: inherit;
            white-space: nowrap;
            align-self: center;
        }

        .btn-login:hover {
            background: var(--dark-sage);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(62, 95, 68, 0.3);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .action-buttons-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }

        .left-buttons {
            display: flex;
            flex-direction: column;
            gap: 0;
            align-items: flex-start;
        }

        .btn-secondary {
            background: transparent;
            color: var(--sage);
            border: none;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: inherit;
            padding: 0.25rem 0;
            white-space: nowrap;
        }

        .btn-secondary:hover {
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

        .info-box {
            padding: 1rem;
            background: rgba(239, 246, 255, 0.8);
            border: 1px solid rgba(59, 130, 246, 0.2);
            border-radius: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .info-box p {
            font-size: 0.875rem;
            color: #1e40af;
            line-height: 1.5;
        }

        .info-box strong {
            font-weight: 700;
        }

        .expiry-notice {
            margin-top: 1.5rem;
            text-align: center;
            font-size: 0.875rem;
            color: #6b7280;
        }

        /* Mobile tweaks */
        @media (max-width: 480px) {
            .login-card {
                padding: 1.5rem;
                border-radius: 1rem;
            }

            .logo {
                width: 3.25rem;
                height: 3.25rem;
            }

            .login-title {
                font-size: 1.4rem;
                margin-bottom: 1.25rem;
            }

            .action-buttons-row {
                flex-direction: column;
                align-items: stretch;
            }

            .btn-login {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Login Card -->
        <div class="login-card">
            <!-- Logo -->
            <div class="logo-container">
                <img src="{{ asset('images/company-logo.jpg') }}" alt="Company Logo" class="logo">
            </div>

            <h2 class="login-title">Accept Invitation</h2>

            <!-- Success Message -->
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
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

            <!-- Info Box -->
            <div class="info-box">
                <p>
                    <strong>You've been invited to join as an agent!</strong><br>
                    Complete your account setup below.
                </p>
            </div>

            <form method="POST" action="{{ route('agent.invite.accept') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $invite->token }}">
                <input type="hidden" name="email" value="{{ $invite->email }}">

                <!-- Email (Display Only) -->
                <div class="form-group">
                    <label for="email_display" class="form-label">Email Address</label>
                    <input id="email_display" 
                           type="email" 
                           value="{{ $invite->email }}" 
                           disabled 
                           class="form-input">
                </div>

                <!-- Full Name -->
                <div class="form-group">
                    <label for="name" class="form-label">Full Name</label>
                    <input id="name" 
                           type="text" 
                           name="name" 
                           value="{{ old('name') }}" 
                           required 
                           class="form-input"
                           placeholder="Enter your full name">
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" 
                           type="password" 
                           name="password" 
                           required
                           class="form-input"
                           placeholder="Create a password">
                </div>

                <!-- Confirm Password -->
                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input id="password_confirmation" 
                           type="password" 
                           name="password_confirmation" 
                           required
                           class="form-input"
                           placeholder="Confirm your password">
                </div>

                <!-- Action Buttons Row -->
                <div class="action-buttons-row">
                    <div class="left-buttons">
                        <a href="{{ route('admin.login') }}" class="btn-secondary">
                            Back to Login
                        </a>
                    </div>
                    <button type="submit" class="btn-login">
                        Create Account
                    </button>
                </div>
            </form>

            <!-- Expiry Notice -->
            <div class="expiry-notice">
                <p>This invitation expires on {{ $invite->expires_at->format('F j, Y \a\t g:i A') }}</p>
            </div>
        </div>
    </div>
</body>
</html>