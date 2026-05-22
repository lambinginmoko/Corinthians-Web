{{-- Reusable Footer Component --}}
<footer class="bg-white text-gray-800 py-4" style="background-color: white !important;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Main footer content --}}
        <div class="footer-content">
            {{-- Left side - Logo and Copyright --}}
            <div class="footer-left">
                {{-- Logo/Photo --}}
                <div class="footer-logo">
                    @if(file_exists(public_path('images/footer-logo.png')))
                        <img src="{{ asset('images/footer-logo.png') }}" alt="Corinthians Logo" class="footer-logo-img">
                    @else
                        <div class="footer-logo-placeholder">
                            <svg class="w-16 h-16 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                    @endif
                </div>
                
                {{-- Copyright beside logo --}}
                <div class="copyright text-sm font-medium">
                    &copy; {{ date('Y') }} Corinthians.
                </div>
            </div>
            
            {{-- Right side - Facebook and Contact --}}
            <div class="footer-right">
                {{-- Facebook Icon --}}
                <div class="footer-social">
                    <a href="https://www.facebook.com/corinthiansrealtyservices" 
                       target="_blank" 
                       rel="noopener noreferrer"
                       class="social-link facebook-link"
                       aria-label="Follow us on Facebook">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </a>
                </div>
                
                {{-- Contact --}}
                <div class="footer-contact text-sm">
                    <p>0917 598 5777</p>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
/* Footer Content Layout - All horizontally aligned */
.footer-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem 0;
}

/* Footer Left - Logo and Copyright side by side */
.footer-left {
    display: flex;
    align-items: center;
    gap: 1rem;
    flex-shrink: 0;
}

.footer-logo {
    display: flex;
    align-items: center;
}

.footer-logo-img {
    max-height: 60px;
    width: auto;
}

.footer-logo-placeholder {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 60px;
    height: 60px;
    background-color: rgba(0, 0, 0, 0.1);
    border-radius: 8px;
}

/* Copyright beside logo */
.copyright {
    color: #374151;
    font-size: 0.875rem;
    font-weight: 500;
    margin-top: 0.25rem; /* Move slightly downward */
}

/* Footer Right - Facebook and Contact horizontally aligned */
.footer-right {
    display: flex;
    align-items: center;
    gap: 1rem;
    flex-shrink: 0;
}

.footer-social {
    display: flex;
}

.social-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    background-color: rgba(0, 0, 0, 0.1);
    border-radius: 50%;
    color: #6b7280;
    transition: all 0.3s ease;
    text-decoration: none;
}

.social-link:hover {
    background-color: rgba(0, 0, 0, 0.2);
    color: #374151;
    transform: translateY(-2px);
}

.facebook-link:hover {
    background-color: #1877f2;
    color: #ffffff;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .footer-content {
        flex-direction: column;
        gap: 1.5rem;
        text-align: center;
    }
    
    .footer-right {
        justify-content: center;
    }
}

@media (max-width: 640px) {
    .footer-logo-img {
        max-height: 50px;
    }
    
    .footer-logo-placeholder {
        width: 50px;
        height: 50px;
    }
    
    .social-link {
        width: 32px;
        height: 32px;
    }
    
    .footer-right {
        gap: 0.75rem;
    }
}
</style>