<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agent Forgot Password</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="logo-container">
                <img src="{{ asset('images/company-logo.jpg') }}" alt="Company Logo" class="logo">
            </div>
            <h2 class="login-title">Agent Forgot Password</h2>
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
            <form method="POST" action="{{ route('agent.forgot-password') }}">
                @csrf
                <div class="form-group">
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required class="form-input" placeholder="Agent email">
                </div>
                <div class="action-buttons-row">
                    <div class="left-buttons">
                        <a href="{{ route('admin.login') }}" class="btn-secondary">Back to Login</a>
                    </div>
                    <button type="submit" class="btn-login">Send Code to Admin</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

