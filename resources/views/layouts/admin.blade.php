<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel Property') }} - Admin</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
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
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    body {
        background: linear-gradient(180deg, var(--cream) 0%, var(--warm-cream) 100%);
        min-height: 100vh;
        margin: 0;
        padding: 0;
    }

    .admin-container {
        min-height: 100vh;
        display: flex;
    }

    /* Sidebar */
    .sidebar {
        width: 260px;
        background: rgba(62, 95, 68, 0.95);
        backdrop-filter: blur(20px);
        flex-shrink: 0;
        color: white;
        position: sticky;
        top: 0;
        height: 100vh;
        overflow-y: auto;
        border-right: 1px solid rgba(255, 255, 255, 0.1);
    }

    .sidebar-content {
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .sidebar-header {
        padding: 2rem 1.5rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        text-align: center;
    }

    .sidebar-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: white;
        letter-spacing: 0.05em;
    }

    .sidebar-nav {
        padding: 1.5rem 0;
        flex: 1;
    }

    .nav-item {
        display: flex;
        align-items: center;
        margin: 0.25rem 1rem;
        padding: 0.875rem 1.25rem;
        color: rgba(255, 255, 255, 0.85);
        text-decoration: none;
        border-radius: 0.75rem;
        font-size: 0.875rem;
        font-weight: 500;
        transition: all 0.2s ease;
    }

    .nav-item:hover {
        background: rgba(255, 255, 255, 0.15);
        color: white;
        transform: translateX(4px);
    }

    .nav-item.active {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        transform: translateX(4px);
    }

    .nav-icon {
        width: 1.25rem;
        height: 1.25rem;
        margin-right: 0.875rem;
        flex-shrink: 0;
    }

    .logout-section {
        padding: 1.5rem 1rem;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .logout-form {
        width: 100%;
    }

    .btn-logout {
        width: 100%;
        padding: 0.875rem 1.25rem;
        background: rgba(184, 84, 80, 0.9);
        color: white;
        border: none;
        border-radius: 0.75rem;
        font-weight: 600;
        font-size: 0.875rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        transition: all 0.2s ease;
    }

    .btn-logout:hover {
        background: var(--dark-red);
        transform: translateY(-1px);
    }

    .logout-icon {
        width: 1.125rem;
        height: 1.125rem;
    }

    /* Main Content */
    .main-content {
        flex: 1;
        padding: 0 2rem 2rem 2rem;
        background: transparent;
        min-height: 100vh;
    }

    /* Content Header - Stick to top with rectangular edges */
.content-header {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border: none; /* Removed border */
    border-bottom: 1px solid rgba(62, 95, 68, 0.1); /* Only bottom border */
    padding: 1.75rem 2rem;
    border-radius: 0; /* Rectangular edges */
    margin-bottom: 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 4px 12px rgba(62, 95, 68, 0.08);
    position: sticky;
    top: 0; /* Stick to very top */
    z-index: 100;
    margin-left: -2rem; /* Extend beyond content padding */
    margin-right: -2rem; /* Extend beyond content padding */
    width: calc(100% + 4rem); /* Compensate for negative margins */
}

    .page-title {
        font-size: 1.5rem !important;
        font-weight: 700;
        color: var(--sage);
        margin: 0;
    }

    .header-actions {
        margin-left: auto;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }
/** 
    .user-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .user-avatar {
        width: 2.25rem;
        height: 2.25rem;
        background: var(--sage);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .user-details {
        text-align: right;
    }

    .user-name {
        font-weight: 600;
        color: var(--sage);
        font-size: 0.875rem;
        line-height: 1.2;
    }

    .user-role {
        font-size: 0.75rem;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    */

    /* Alerts */
    .alert {
        padding: 1.25rem 1.5rem;
        border-radius: 0.75rem;
        margin-bottom: 1.5rem;
        font-weight: 500;
        border-left: 4px solid;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(62, 95, 68, 0.1);
        box-shadow: 0 2px 8px rgba(62, 95, 68, 0.08);
    }

    .alert-success {
        border-left-color: #22c55e;
        color: #166534;
        background: rgba(220, 252, 231, 0.95);
        border-color: rgba(34, 197, 94, 0.2);
    }

    .alert-error {
        border-left-color: var(--accent-red);
        color: var(--dark-red);
        background: rgba(254, 242, 242, 0.95);
        border-color: rgba(184, 84, 80, 0.2);
    }

    .alert-title {
        font-weight: 700;
        margin-bottom: 0.25rem;
    }

    /* Mobile Responsive */
    .mobile-sidebar-toggle {
        display: none;
        position: fixed;
        top: 1rem;
        right: 1rem;
        width: 3rem;
        height: 3rem;
        background: var(--sage);
        border: none;
        border-radius: 50%;
        color: white;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(62, 95, 68, 0.3);
        z-index: 1000;
    }

    .sidebar-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 999;
    }

    /* Mobile Styles */
    @media (max-width: 768px) {
        .admin-container {
            flex-direction: column;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: -260px;
            width: 260px;
            height: 100vh;
            z-index: 1000;
            transition: left 0.3s ease;
        }

        .sidebar.active {
            left: 0;
        }

        .sidebar-overlay.active {
            display: block;
        }

        .main-content {
        padding: 0 1rem 1rem 1rem; 
        width: 100%;
    }

    .content-header {
        padding: 1.25rem 1.5rem;
        position: relative;
        top: 0;
        border-radius: 0; /* Keep rectangular on mobile */
        margin-left: -1rem; /* Adjust for mobile padding */
        margin-right: -1rem;
        width: calc(100% + 2rem);
        flex-wrap: wrap;
        align-items: flex-start;
    }

    .content-header .page-title {
        font-size: 1.25rem !important;
        width: 100%;
    }

    .header-actions {
        width: 100%;
        margin-left: 0;
        justify-content: flex-start;
    }

    .header-actions > * {
        width: 100%;
    }

        .mobile-sidebar-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .page-title {
            font-size: 1.25rem;
        }

        .user-info {
            display: none;
        }
    }

    /* Scrollbar Styling */
    .sidebar::-webkit-scrollbar {
        width: 4px;
    }

    .sidebar::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.1);
    }

    .sidebar::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.3);
        border-radius: 2px;
    }

    .sidebar::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.5);
    }
    </style>

</head>
<body class="antialiased">
    <div class="admin-container">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-content">
                <div class="sidebar-header">
                    <div class="sidebar-title">ADMIN PANEL</div>
                </div>
                
                <nav class="sidebar-nav">
                    <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        Dashboard
                    </a>
                    
                    <a href="{{ route('admin.properties.index') }}" class="nav-item {{ request()->routeIs('admin.properties.*') ? 'active' : '' }}">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        Properties
                    </a>
                    
                    <a href="{{ route('admin.inquiries.index') }}" class="nav-item {{ request()->routeIs('admin.inquiries.*') ? 'active' : '' }}">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2 2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                        </svg>
                        Inquiries
                    </a>

                    <a href="{{ route('admin.events.index') }}" class="nav-item {{ request()->routeIs('admin.events.*') || request()->routeIs('admin.faqs.*') ? 'active' : '' }}">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16h6m2 5H7a2 2 0 01-2-2V7a2 2 0 012-2h3l2-2h4l2 2h3a2 2 0 012 2v12a2 2 0 01-2 2z"/>
                        </svg>
                        Events & FAQs
                    </a>
                </nav>
                
                <div class="logout-section">
                    <form method="POST" action="{{ route('admin.logout') }}" class="logout-form">
                        @csrf
                        <button type="submit" class="btn-logout">
                            <svg class="logout-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            Log Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Sidebar Overlay for Mobile -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <header class="content-header" style="display:flex; align-items:center; gap:1rem;">
                <h2 class="page-title" style="margin:0;">
                    @yield('header')
                </h2>
                <div class="header-actions">
                    @yield('header_actions')
                </div>
                
                <!-- User Info 
                <div class="user-info">
                    <div class="user-avatar">
                        A
                    </div>
                    <div class="user-details">
                        <div class="user-name">Administrator</div>
                        <div class="user-role">Admin</div>
                    </div>
                </div>
                -->
            </header>

            <!-- Success Alert -->
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Error Alert -->
            @if (session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Page Content -->
            @yield('content')
        </div>
    </div>

    <!-- Mobile Sidebar Toggle -->
    <button class="mobile-sidebar-toggle" id="mobileSidebarToggle">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
    </button>

    <script>
        // Mobile sidebar toggle functionality
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const mobileSidebarToggle = document.getElementById('mobileSidebarToggle');

        function toggleSidebar() {
            sidebar.classList.toggle('active');
            sidebarOverlay.classList.toggle('active');
        }

        mobileSidebarToggle.addEventListener('click', toggleSidebar);
        sidebarOverlay.addEventListener('click', toggleSidebar);

        // Close sidebar when clicking nav items on mobile
        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('click', () => {
                if (window.innerWidth <= 768) {
                    sidebar.classList.remove('active');
                    sidebarOverlay.classList.remove('active');
                }
            });
        });
    </script>
</body>
</html>