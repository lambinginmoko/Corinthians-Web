<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Reset Code</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    </head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="logo-container">
                <img src="{{ asset('images/company-logo.jpg') }}" alt="Company Logo" class="logo">
            </div>
            <h2 class="login-title">Verify Reset Code</h2>
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-error">
                    <ul class="error-list">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form method="POST" action="{{ route('agent.reset-password') }}">
                @csrf
                <div class="form-group">
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required class="form-input" placeholder="Agent email">
                </div>
                <div class="form-group">
                    <input id="code" type="text" name="code" value="{{ old('code') }}" required class="form-input" placeholder="Verification code">
                </div>
                <div class="form-group">
                    <input id="password" type="password" name="password" required class="form-input" placeholder="New password">
                </div>
                <div class="form-group">
                    <input id="password_confirmation" type="password" name="password_confirmation" required class="form-input" placeholder="Confirm new password">
                </div>
                <div class="action-buttons-row">
                    <div class="left-buttons">
                        <a href="{{ route('agent.forgot-password') }}" class="btn-secondary">Back</a>
                    </div>
                    <button type="submit" class="btn-login">Reset Password</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

