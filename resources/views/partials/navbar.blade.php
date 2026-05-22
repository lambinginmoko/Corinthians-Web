<style>
    nav { border-bottom: 1px solid #e5e7eb; }
    nav a:hover:not(.logo), nav button:hover { background-color: transparent !important; color: #374151 !important; }
    #mobileMenuBtn { border: 1px solid #d1d5db; }
    .mobile-nav-link { display:block; width:100%; padding:0.75rem 0.25rem; color:#374151; font-size:0.95rem; font-weight:500; border-bottom:1px solid #f3f4f6; background:none; border-left:none; border-right:none; border-top:none; }
    .mobile-nav-link:last-child { border-bottom:none; }
    .navbar-auth-wrap { position: relative; }
    .navbar-auth-btn { color:#374151; padding:0.5rem 1rem; border-radius:0.375rem; font-size:0.875rem; font-weight:600; border:1px solid transparent; background:transparent; cursor:pointer; }
    .user-dropdown { position:absolute; right:0; top:calc(100% + 0.5rem); width:240px; border:1px solid #e5e7eb; border-radius:0.5rem; background:#fff; box-shadow:0 12px 28px rgba(0,0,0,0.12); z-index:70; overflow:hidden; }
    .user-dropdown.hidden { display:none; }
    .user-dropdown-item { display:block; width:100%; text-align:left; padding:0.6rem 0.85rem; font-size:0.875rem; color:#374151; border:none; background:#fff; text-decoration:none; cursor:pointer; }
    .user-dropdown-item:hover { background:#f9fafb; }
    .user-dropdown-meta { padding:0.6rem 0.85rem; font-size:0.75rem; color:#6b7280; border-top:1px solid #f3f4f6; }
    .user-dropdown-danger { border-top:1px solid #f3f4f6; }
    .global-auth-modal { position:fixed; inset:0; z-index:110; background:rgba(0,0,0,0.5); padding:1rem; }
    .global-auth-modal.hidden { display:none; }
    .global-auth-modal-card { width:100%; max-width:44rem; margin:3rem auto 0 auto; border-radius:0.5rem; background:#fff; padding:1.25rem; box-shadow:0 20px 45px rgba(0,0,0,0.25); }
    .global-auth-grid { margin-top:1rem; display:grid; gap:1rem; grid-template-columns:1fr; }
    .global-auth-form { border:1px solid #e5e7eb; border-radius:0.5rem; padding:0.85rem; display:flex; flex-direction:column; gap:0.65rem; }
    .global-auth-form-input { border:1px solid #d1d5db; border-radius:0.375rem; padding:0.65rem 0.75rem; font-size:0.875rem; }
    .global-auth-form-input:focus { outline:none; border-color:#3b82f6; box-shadow:0 0 0 3px rgba(59,130,246,0.12); }
    .global-auth-submit { border:none; border-radius:0.375rem; background:#2563eb; color:#fff; padding:0.65rem 0.75rem; font-weight:600; cursor:pointer; }
    .global-auth-submit:hover { background:#1d4ed8; }
    @media (min-width: 768px) { .global-auth-grid { grid-template-columns:1fr 1fr; } }
</style>
<nav class="bg-white" style="background-color: #FFFFFF;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <a href="{{ route('home') }}" class="logo">
                        <img class="h-16 w-auto" src="{{ asset('images/company-logo.jpg') }}" alt="Logo">
                    </a>
                </div>
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-4">
                        <a href="{{ route('home') }}" class="text-gray-700 hover:text-white px-4 py-2 rounded-md text-sm font-medium transition-colors duration-200">Home</a>
                        <a href="{{ route('properties.index') }}" class="text-gray-700 hover:text-white px-4 py-2 rounded-md text-sm font-medium transition-colors duration-200">Properties</a>
                        <!-- New Chatbot Trigger Link -->
                        <a href="#" id="navbarChatTrigger" class="text-gray-700 hover:text-white px-4 py-2 rounded-md text-sm font-medium transition-colors duration-200">CRS Assistant</a>
                    </div>
                </div>
            </div>
            <div class="hidden md:block">
                <div class="ml-4 flex items-center md:ml-6 navbar-auth-wrap">
                    @guest
                        <button id="navbarLoginBtn" type="button" class="navbar-auth-btn">
                            Login / Sign Up
                        </button>
                    @else
                        <button id="userMenuBtn" type="button" class="navbar-auth-btn">
                            Hello, {{ auth()->user()->name }}
                            @if(!auth()->user()->hasVerifiedEmail())
                                <span class="ml-1 text-amber-600" title="Unverified Email">⚠</span>
                            @endif
                        </button>
                        <div id="userMenuDropdown" class="user-dropdown hidden">
                            <a href="{{ route('home') }}" class="user-dropdown-item">Profile</a>
                            <div class="user-dropdown-meta">
                                Verification: {{ auth()->user()->hasVerifiedEmail() ? 'Verified' : 'Unverified' }}
                            </div>
                            @if(!auth()->user()->hasVerifiedEmail())
                                <form method="POST" action="{{ route('verification.send') }}">
                                    @csrf
                                    <button type="submit" class="user-dropdown-item">Resend Verification Email</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('client.logout') }}">
                                @csrf
                                <button type="submit" class="user-dropdown-item user-dropdown-danger">Logout</button>
                            </form>
                        </div>
                    @endguest
                </div>
            </div>
            <button
                id="mobileMenuBtn"
                type="button"
                class="md:hidden inline-flex items-center justify-center p-2 rounded-md text-gray-700"
                aria-controls="mobileNavMenu"
                aria-expanded="false"
                aria-label="Open main menu"
            >
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        <div id="mobileNavMenu" class="md:hidden hidden pt-1 pb-3">
            <a href="{{ route('home') }}" class="mobile-nav-link">Home</a>
            <a href="{{ route('properties.index') }}" class="mobile-nav-link">Properties</a>
            <a href="#" id="mobileNavbarChatTrigger" class="mobile-nav-link">CRS Assistant</a>
            @guest
                <button id="mobileNavbarLoginBtn" type="button" class="mobile-nav-link text-left">Login / Sign Up</button>
            @else
                <div class="mobile-nav-link">
                    Hello, {{ auth()->user()->name }}
                    @if(!auth()->user()->hasVerifiedEmail())
                        <span class="ml-1 text-amber-600" title="Unverified Email">⚠</span>
                    @endif
                </div>
                @if(!auth()->user()->hasVerifiedEmail())
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit" class="mobile-nav-link text-left">Resend Verification Email</button>
                    </form>
                @endif
                <form method="POST" action="{{ route('client.logout') }}">
                    @csrf
                    <button type="submit" class="mobile-nav-link text-left">Logout</button>
                </form>
            @endguest
        </div>
    </div>
</nav>

@auth
@if(!auth()->user()->hasVerifiedEmail() && session('show_unverified_banner'))
<div id="unverifiedBanner" class="bg-amber-50 border-b border-amber-200 px-4 py-2 text-sm text-amber-800">
    <div class="max-w-7xl mx-auto flex items-center justify-between gap-3">
        <span>Your email is not verified. Please check your inbox to unlock full features.</span>
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="underline font-semibold">Resend Email</button>
        </form>
    </div>
</div>
@endif
@endauth

@if(session('status'))
<div class="px-4 py-2 text-sm bg-green-50 text-green-700 border-b border-green-200">
    <div class="max-w-7xl mx-auto">{{ session('status') }}</div>
</div>
@endif

<div id="globalAuthModal" class="global-auth-modal hidden">
    <div class="global-auth-modal-card">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <h3 style="font-size:1.125rem; font-weight:700; color:#1f2937;">Login or Create Account</h3>
            <button type="button" onclick="closeInquiryAuthModal()" style="color:#6b7280; background:none; border:none; cursor:pointer;">X</button>
        </div>
        <p style="margin-top:0.5rem; color:#4b5563; font-size:0.875rem;">To inquire for a property, please log in or create an account.</p>
        <div class="global-auth-grid">
            <form method="POST" action="{{ route('client.login') }}" class="global-auth-form">
                @csrf
                <input type="hidden" name="property_id" id="globalLoginPropertyId" value="">
                <h4 style="font-weight:600; color:#1f2937;">Login</h4>
                <input type="email" name="email" placeholder="Email" class="global-auth-form-input" required>
                <input type="password" name="password" placeholder="Password" class="global-auth-form-input" required>
                <button type="submit" class="global-auth-submit">Login</button>
            </form>
            <form method="POST" action="{{ route('client.register') }}" class="global-auth-form">
                @csrf
                <input type="hidden" name="property_id" id="globalRegisterPropertyId" value="">
                <h4 style="font-weight:600; color:#1f2937;">Sign Up</h4>
                <input type="text" name="name" placeholder="Full name" class="global-auth-form-input" required>
                <input type="email" name="email" placeholder="Email" class="global-auth-form-input" required>
                <input type="password" name="password" placeholder="Password" class="global-auth-form-input" required>
                <input type="password" name="password_confirmation" placeholder="Confirm password" class="global-auth-form-input" required>
                <button type="submit" class="global-auth-submit">Create Account</button>
            </form>
        </div>
    </div>
</div>

<style></style>

<!-- CRS Chatbot script is loaded globally in layout -->
<script>
    window.CRSDialogflowConfig = {
        languageCode: @json(env('DIALOGFLOW_LANGUAGE_CODE', 'en')),
        proxyUrl: @json(url('/api/dialogflow/detect-intent')),
        app: {
            isAuthenticated: @json(auth()->check()),
            isEmailVerified: @json(auth()->check() ? auth()->user()->hasVerifiedEmail() : false),
            loginUrl: @json(url('/login')),
            currentUrl: @json(url()->current())
        }
    };
</script>
  <script src="{{ asset('js/crs-chatbot-widget.js') }}" defer></script>

<!-- Script to handle the navbar trigger for new JavaScript chatbot -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get the trigger link we added to the navbar
        const chatTrigger = document.getElementById('navbarChatTrigger');
        const mobileChatTrigger = document.getElementById('mobileNavbarChatTrigger');
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileNavMenu = document.getElementById('mobileNavMenu');
        const userMenuBtn = document.getElementById('userMenuBtn');
        const userMenuDropdown = document.getElementById('userMenuDropdown');
        const navbarLoginBtn = document.getElementById('navbarLoginBtn');
        const mobileNavbarLoginBtn = document.getElementById('mobileNavbarLoginBtn');
        
        if (chatTrigger) {
            // Add a click event listener to the link
            chatTrigger.addEventListener('click', function(e) {
                e.preventDefault(); // Prevent the link from navigating
                openChatWidget();
            });
        }

        if (mobileChatTrigger) {
            mobileChatTrigger.addEventListener('click', function(e) {
                e.preventDefault();
                openChatWidget();
                if (mobileNavMenu) {
                    mobileNavMenu.classList.add('hidden');
                    if (mobileMenuBtn) mobileMenuBtn.setAttribute('aria-expanded', 'false');
                }
            });
        }

        if (mobileMenuBtn && mobileNavMenu) {
            mobileMenuBtn.addEventListener('click', function() {
                const isHidden = mobileNavMenu.classList.toggle('hidden');
                mobileMenuBtn.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
            });
        }

        const triggerClientLogin = () => {
            if (typeof window.openInquiryAuthModal === 'function') {
                window.openInquiryAuthModal();
            }
        };

        if (navbarLoginBtn) {
            navbarLoginBtn.addEventListener('click', triggerClientLogin);
        }

        if (mobileNavbarLoginBtn) {
            mobileNavbarLoginBtn.addEventListener('click', triggerClientLogin);
        }

        if (userMenuBtn && userMenuDropdown) {
            userMenuBtn.addEventListener('click', function () {
                userMenuDropdown.classList.toggle('hidden');
            });

            document.addEventListener('click', function (event) {
                if (!userMenuBtn.contains(event.target) && !userMenuDropdown.contains(event.target)) {
                    userMenuDropdown.classList.add('hidden');
                }
            });
        }

        window.openInquiryAuthModal = function (propertyId = '') {
            const modal = document.getElementById('globalAuthModal');
            const loginPropertyId = document.getElementById('globalLoginPropertyId');
            const registerPropertyId = document.getElementById('globalRegisterPropertyId');
            if (!modal) return;
            if (loginPropertyId) loginPropertyId.value = propertyId || '';
            if (registerPropertyId) registerPropertyId.value = propertyId || '';
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        };

        window.closeInquiryAuthModal = function () {
            const modal = document.getElementById('globalAuthModal');
            if (!modal) return;
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        };

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                window.closeInquiryAuthModal();
            }
        });

        function openChatWidget() {
            console.log('Opening chat widget...');
            console.log('CRSChatbot available:', !!window.CRSChatbot);
            
            // Try to initialize if not available
            if (!window.CRSChatbot) {
                console.log('CRSChatbot not available, trying to initialize...');
                console.log('CRSChatbot class available:', typeof CRSChatbot);
                try {
                    if (typeof CRSChatbot !== 'undefined') {
                        window.CRSChatbot = new CRSChatbot();
                        console.log('CRSChatbot initialized on demand');
                    } else {
                        console.error('CRSChatbot class not defined');
                    }
                } catch (error) {
                    console.error('Error initializing CRSChatbot on demand:', error);
                }
            }
            
            // Use the CRS Chatbot
            if (window.CRSChatbot) {
                console.log('Opening CRSChatbot...');
                window.CRSChatbot.open();
            } else {
                console.error('CRSChatbot still not available');
                alert('Chatbot is not available. Please refresh the page and try again.');
            }
        }
    });
</script>