<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Viewer - Invite System</title>
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(180deg, #FAF9EE 0%, #F8F6F0 100%);
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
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
        .table-section {
            margin-bottom: 30px;
        }
        .table-section h2 {
            color: #3E5F44;
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        th {
            background: #3E5F44;
            color: white;
            font-weight: 600;
        }
        tr:hover {
            background: #f8f9fa;
        }
        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }
        .status-accepted {
            background: #d1fae5;
            color: #065f46;
        }
        .status-expired {
            background: #fee2e2;
            color: #991b1b;
        }
        .status-revoked {
            background: #f3f4f6;
            color: #374151;
        }
        .back-link {
            display: inline-block;
            background: #3E5F44;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        .back-link:hover {
            background: #2A4030;
        }
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #6b7280;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('test-invite') }}" class="back-link">← Back to Test Page</a>
        
        <div class="header">
            <h1>🗄️ Database Viewer</h1>
            <p>View all data related to the invite system</p>
        </div>

        <div class="table-section">
            <h2>👥 Users Table</h2>
            @if($users->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Is Admin</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="status-badge {{ $user->role === 'admin' ? 'status-accepted' : 'status-pending' }}">
                                        {{ $user->role }}
                                    </span>
                                </td>
                                <td>{{ $user->is_admin ? 'Yes' : 'No' }}</td>
                                <td>{{ $user->created_at->format('M j, Y g:i A') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state">No users found. Run the admin seeder first.</div>
            @endif
        </div>

        <div class="table-section">
            <h2>📧 Invites Table</h2>
            @if($invites->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Invited By</th>
                            <th>Expires At</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invites as $invite)
                            <tr>
                                <td>{{ $invite->id }}</td>
                                <td>{{ $invite->email }}</td>
                                <td>
                                    <span class="status-badge status-{{ $invite->status }}">
                                        {{ ucfirst($invite->status) }}
                                    </span>
                                </td>
                                <td>{{ $invite->inviter->name ?? 'Unknown' }}</td>
                                <td>{{ $invite->expires_at->format('M j, Y g:i A') }}</td>
                                <td>{{ $invite->created_at->format('M j, Y g:i A') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state">No invites found. Create some invites from the admin panel.</div>
            @endif
        </div>

        <div class="table-section">
            <h2>🔑 Password Resets Table</h2>
            @if($passwordResets->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>Email</th>
                            <th>Created At</th>
                            <th>Expires At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($passwordResets as $reset)
                            <tr>
                                <td>{{ $reset->email }}</td>
                                <td>{{ $reset->created_at->format('M j, Y g:i A') }}</td>
                                <td>{{ $reset->created_at->addMinutes(60)->format('M j, Y g:i A') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state">No password resets found. Try the forgot password flow.</div>
            @endif
        </div>

        <div class="table-section">
            <h2>🧪 Quick Test Actions</h2>
            <p>Use these links to quickly test the system:</p>
            <div style="margin: 20px 0;">
                <a href="{{ route('admin.login') }}" style="display: inline-block; background: #3E5F44; color: white; padding: 10px 20px; text-decoration: none; border-radius: 6px; margin: 5px;">Admin Login</a>
                <a href="{{ route('admin.invites.index') }}" style="display: inline-block; background: #3E5F44; color: white; padding: 10px 20px; text-decoration: none; border-radius: 6px; margin: 5px;">Send Invite</a>
                <a href="{{ route('admin.forgot-password') }}" style="display: inline-block; background: #3E5F44; color: white; padding: 10px 20px; text-decoration: none; border-radius: 6px; margin: 5px;">Forgot Password</a>
            </div>
        </div>
    </div>
</body>
</html>
