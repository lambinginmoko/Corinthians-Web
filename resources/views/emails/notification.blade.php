<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Notification')</title>
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f8f9fa;
            margin: 0;
            padding: 20px;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .email-header {
            background: linear-gradient(135deg, #3E5F44, #5A7B60);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .email-title {
            font-size: 24px;
            font-weight: 700;
            margin: 0 0 10px 0;
        }
        .email-subtitle {
            font-size: 16px;
            opacity: 0.9;
            margin: 0;
        }
        .email-content {
            padding: 30px 20px;
        }
        .email-text {
            font-size: 16px;
            margin-bottom: 20px;
            color: #555;
        }
        .property-info {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 6px;
            padding: 20px;
            margin: 20px 0;
        }
        .property-info h3 {
            margin: 0 0 15px 0;
            color: #3E5F44;
            font-size: 18px;
        }
        .property-info p {
            margin: 8px 0;
            font-size: 14px;
        }
        .button {
            display: inline-block;
            padding: 12px 24px;
            background-color: #3E5F44;
            color: #ffffff;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 16px;
            text-align: center;
            border: 2px solid #3E5F44;
            transition: all 0.3s ease;
        }
        .button:hover {
            background-color: #2A4030;
            border-color: #2A4030;
        }
        .email-footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-top: 1px solid #e9ecef;
        }
        .email-footer p {
            margin: 0;
            font-size: 14px;
            color: #666;
        }
        .alert {
            padding: 15px;
            margin: 20px 0;
            border-radius: 6px;
            border-left: 4px solid;
        }
        .alert-success {
            background-color: #d4edda;
            border-left-color: #28a745;
            color: #155724;
        }
        .alert-error {
            background-color: #f8d7da;
            border-left-color: #dc3545;
            color: #721c24;
        }
        .error-list {
            margin: 0;
            padding-left: 20px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h1 class="email-title">@yield('title', 'Corinthians Realty Services')</h1>
            <p class="email-subtitle">@yield('subtitle', 'Notification')</p>
        </div>
        
        <div class="email-content">
            @yield('content')
        </div>
        
        <div class="email-footer">
            <p>This is an automated message from the Corinthians Realty Services.</p>
            <p>Please do not reply to this email.</p>
        </div>
    </div>
</body>
</html>