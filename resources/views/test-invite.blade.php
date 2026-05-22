<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Invite System</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(180deg, #FAF9EE 0%, #F8F6F0 100%);
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 8px 24px rgba(62, 95, 68, 0.12);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #3E5F44;
        }
        .header h1 {
            color: #3E5F44;
            margin: 0 0 10px 0;
        }
        .section {
            margin-bottom: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #3E5F44;
        }
        .section h2 {
            color: #3E5F44;
            margin: 0 0 15px 0;
        }
        .test-link {
            display: inline-block;
            background: #3E5F44;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 6px;
            margin: 10px 5px;
            transition: background 0.3s ease;
        }
        .test-link:hover {
            background: #2A4030;
        }
        .code-block {
            background: #2d3748;
            color: #e2e8f0;
            padding: 15px;
            border-radius: 6px;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            margin: 10px 0;
            overflow-x: auto;
        }
        .step {
            margin: 15px 0;
            padding: 15px;
            background: white;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
        }
        .step-number {
            background: #3E5F44;
            color: white;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 10px;
        }
        .alert {
            padding: 15px;
            border-radius: 6px;
            margin: 15px 0;
        }
        .alert-info {
            background: #dbeafe;
            color: #1e40af;
            border: 1px solid #93c5fd;
        }
        .alert-warning {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fbbf24;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🧪 Invite System Test Page</h1>
            <p>Test the complete invite and password reset flow locally</p>
        </div>

        <div class="section">
            <h2>📋 Test Steps</h2>
            
            <div class="step">
                <span class="step-number">1</span>
                <strong>Create an Admin Account</strong>
                <p>First, seed an admin account to test the invite system:</p>
                <div class="code-block">php artisan db:seed --class=AdminSeeder</div>
            </div>

            <div class="step">
                <span class="step-number">2</span>
                <strong>Login as Admin</strong>
                <p>Login with the seeded admin credentials:</p>
                <div class="code-block">
                    Email: admin@example.com<br>
                    Password: ChangeMe!Strong123
                </div>
                <a href="{{ route('admin.login') }}" class="test-link">Go to Admin Login</a>
            </div>

            <div class="step">
                <span class="step-number">3</span>
                <strong>Add an Agent</strong>
                <p>From the admin dashboard, click "Agent" and send an invite to a test email.</p>
                <a href="{{ route('admin.invites.index') }}" class="test-link">Go to Agent Management</a>
            </div>

            <div class="step">
                <span class="step-number">4</span>
                <strong>Test Invite Acceptance</strong>
                <p>Use the test invite link below to simulate clicking the email link:</p>
                <div class="alert alert-info">
                    <strong>Test Email:</strong> Use any email you invited (e.g., test@example.com)<br>
                    <strong>Test Token:</strong> Use the token from the database or create a test one
                </div>
                <a href="{{ route('agent.invite.accept', ['token' => 'test-token-123', 'email' => 'test@example.com']) }}" class="test-link">Test Invite Acceptance</a>
            </div>

            <div class="step">
                <span class="step-number">5</span>
                <strong>Test Password Reset</strong>
                <p>Test the password reset flow for any existing user:</p>
                <a href="{{ route('admin.forgot-password') }}" class="test-link">Test Password Reset</a>
            </div>
        </div>

        <div class="section">
            <h2>🔗 Quick Test Links</h2>
            <p>Use these links to quickly test different parts of the system:</p>
            
            <a href="{{ route('admin.login') }}" class="test-link">Admin Login</a>
            <a href="{{ route('admin.dashboard') }}" class="test-link">Admin Dashboard</a>
            <a href="{{ route('admin.invites.index') }}" class="test-link">Agent Management</a>
            <a href="{{ route('admin.forgot-password') }}" class="test-link">Forgot Password</a>
            <a href="{{ route('test-database') }}" class="test-link">View Database</a>
        </div>

        <div class="section">
            <h2>📊 Database Check</h2>
            <p>Check the database to see created records:</p>
            <div class="code-block">
                # Check users table
                SELECT id, name, email, role, is_admin FROM users;
                
                # Check invites table  
                SELECT id, email, status, expires_at, invited_by FROM invites;
                
                # Check password_resets table
                SELECT email, created_at FROM password_resets;
            </div>
        </div>

        <div class="section">
            <h2>⚠️ Important Notes</h2>
            <div class="alert alert-warning">
                <strong>For Testing:</strong><br>
                • The invite email won't actually be sent in development<br>
                • Use the test links above to simulate clicking email links<br>
                • Check the database to see created records<br>
                • All tokens are valid for testing purposes
            </div>
        </div>

        <div class="section">
            <h2>🧪 Test Scenarios</h2>
            <div class="step">
                <strong>Scenario 1: Complete Agent Flow</strong>
                <p>1. Login as admin → 2. Add agent → 3. Use test link to accept → 4. Login as new agent</p>
            </div>
            <div class="step">
                <strong>Scenario 2: Password Reset Flow</strong>
                <p>1. Login as any user → 2. Go to forgot password → 3. Enter email → 4. Use reset link → 5. Set new password</p>
            </div>
            <div class="step">
                <strong>Scenario 3: Security Tests</strong>
                <p>1. Try to access admin routes as agent → 2. Try expired tokens → 3. Try invalid tokens</p>
            </div>
        </div>
    </div>
</body>
</html>
