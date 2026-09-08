<!DOCTYPE html>
<html lang="{{ $currentLocale === 'bn' ? 'bn' : 'en' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Home') · {{ $settings->school_name ?? 'SHAFIESTA' }}</title>
    <meta name="description" content="@yield('meta_description', $websiteSettings['meta_description'] ?? (($settings->school_name ?? 'SHAFIESTA') . ' — Premier educational institution dedicated to academic excellence and character development.'))">
    <meta property="og:title" content="@yield('title', 'Home') · {{ $settings->school_name ?? 'SHAFIESTA' }}">
    <meta property="og:description" content="@yield('meta_description', 'Premier educational institution')">
    <meta property="og:type" content="website">
    <link rel="icon" href="{{ school_favicon_url() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/public-site.css') }}">
    @stack('styles')
</head>
<body data-locale="{{ $currentLocale ?? 'en' }}">

    {{-- ═══ Top Info Bar ═══ --}}
    @php
        $contactPhone = $websiteSettings['contact_phone'] ?? ($settings->phone ?? '');
        $contactEmail = $websiteSettings['contact_email'] ?? ($settings->email ?? '');
        $contactAddress = $websiteSettings['contact_address'] ?? ($settings->address ?? '');
    @endphp
    <div class="pw-topbar">
        <div class="container">
            <div class="pw-topbar-left">
                @if($contactPhone)
                    <a href="tel:{{ $contactPhone }}"><i class="bi bi-telephone-fill"></i> {{ $contactPhone }}</a>
                @endif
                @if($contactEmail)
                    <a href="mailto:{{ $contactEmail }}" class="d-none-mobile"><i class="bi bi-envelope-fill"></i> {{ $contactEmail }}</a>
                @endif
                @if($contactAddress)
                    <span class="d-none-mobile"><i class="bi bi-geo-alt-fill"></i> {{ Str::limit($contactAddress, 60) }}</span>
                @endif
            </div>
            <div class="pw-topbar-right">
                @if($websiteSettings['facebook_url'] ?? null)
                    <a href="{{ $websiteSettings['facebook_url'] }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                @endif
                @if($websiteSettings['youtube_url'] ?? null)
                    <a href="{{ $websiteSettings['youtube_url'] }}" target="_blank" rel="noopener" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                @endif
                @if($websiteSettings['instagram_url'] ?? null)
                    <a href="{{ $websiteSettings['instagram_url'] }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                @endif
                @if($websiteSettings['linkedin_url'] ?? null)
                    <a href="{{ $websiteSettings['linkedin_url'] }}" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                @endif
            </div>
        </div>
    </div>

    {{-- ═══ Header ═══ --}}
    <header class="pw-header has-topbar" id="pwHeader">
        <div class="pw-header-inner">
            <a class="pw-brand" href="{{ route('public.home') }}">
                @if($settings && $settings->school_logo)
                    <img src="{{ asset('storage/'.$settings->school_logo) }}" alt="{{ $settings->school_name ?? 'SHAFIESTA' }}">
                @else
                    <span style="width:48px;height:48px;border-radius:10px;background:var(--pw-primary);color:#fff;display:inline-flex;align-items:center;justify-content:center;font-weight:700;font-size:1.1rem;font-family:var(--pw-font-heading);">S</span>
                @endif
                <div>
                    <div class="pw-brand-name">{{ $settings->school_name ?? 'SHAFIESTA' }}</div>
                    <div class="pw-brand-sub">{{ $websiteSettings['hero_subtitle'] ?? 'Excellence in Education' }}</div>
                </div>
            </a>

            <nav class="pw-nav" id="pwNav">
                <a class="nav-link {{ request()->routeIs('public.home') ? 'active' : '' }}" href="{{ route('public.home') }}">Home</a>
                <a class="nav-link {{ request()->routeIs('public.about') ? 'active' : '' }}" href="{{ route('public.about') }}">About</a>
                <a class="nav-link {{ request()->routeIs('public.teachers*') ? 'active' : '' }}" href="{{ route('public.teachers') }}">Teachers</a>
                <a class="nav-link {{ request()->routeIs('public.notices*') ? 'active' : '' }}" href="{{ route('public.notices') }}">Notices</a>
                <a class="nav-link {{ request()->routeIs('public.events*') ? 'active' : '' }}" href="{{ route('public.events') }}">Events</a>
                <a class="nav-link {{ request()->routeIs('public.gallery*') ? 'active' : '' }}" href="{{ route('public.gallery') }}">Gallery</a>
                <a class="nav-link {{ request()->routeIs('public.contact') ? 'active' : '' }}" href="{{ route('public.contact') }}">Contact</a>
                <a class="pw-cta-btn" href="{{ route('public.admission') }}">
                    <i class="bi bi-arrow-right-circle"></i> Admission
                </a>
            </nav>

            <button class="pw-mobile-toggle" id="pwMobileToggle" aria-label="Open menu">
                <i class="bi bi-list"></i>
            </button>
        </div>

        {{-- Mobile Navigation --}}
        <div class="pw-nav-overlay" id="pwNavOverlay"></div>
        <nav class="pw-nav-mobile" id="pwNavMobile">
            <button class="pw-mobile-close" id="pwMobileClose" aria-label="Close menu">
                <i class="bi bi-x-lg"></i>
            </button>
            <a class="nav-link {{ request()->routeIs('public.home') ? 'active' : '' }}" href="{{ route('public.home') }}">Home</a>
            <a class="nav-link {{ request()->routeIs('public.about') ? 'active' : '' }}" href="{{ route('public.about') }}">About</a>
            <a class="nav-link {{ request()->routeIs('public.teachers*') ? 'active' : '' }}" href="{{ route('public.teachers') }}">Teachers</a>
            <a class="nav-link {{ request()->routeIs('public.notices*') ? 'active' : '' }}" href="{{ route('public.notices') }}">Notices</a>
            <a class="nav-link {{ request()->routeIs('public.events*') ? 'active' : '' }}" href="{{ route('public.events') }}">Events</a>
            <a class="nav-link {{ request()->routeIs('public.news*') ? 'active' : '' }}" href="{{ route('public.news') }}">News</a>
            <a class="nav-link {{ request()->routeIs('public.gallery*') ? 'active' : '' }}" href="{{ route('public.gallery') }}">Gallery</a>
            <a class="nav-link {{ request()->routeIs('public.achievements*') ? 'active' : '' }}" href="{{ route('public.achievements') }}">Achievements</a>
            <a class="nav-link {{ request()->routeIs('public.facilities*') ? 'active' : '' }}" href="{{ route('public.facilities') }}">Facilities</a>
            <a class="nav-link {{ request()->routeIs('public.downloads*') ? 'active' : '' }}" href="{{ route('public.downloads') }}">Downloads</a>
            <a class="nav-link {{ request()->routeIs('public.videos*') ? 'active' : '' }}" href="{{ route('public.videos') }}">Videos</a>
            <a class="nav-link {{ request()->routeIs('public.contact') ? 'active' : '' }}" href="{{ route('public.contact') }}">Contact</a>
            <a class="pw-mobile-cta" href="{{ route('public.admission') }}">Apply for Admission</a>
            @auth
            <a class="nav-link" href="{{ route('dashboard') }}" style="color:var(--pw-secondary);"><i class="bi bi-speedometer2"></i> Admin Panel</a>
            @endauth
        </nav>
    </header>

    {{-- Page Content --}}
    @yield('content')

    {{-- ═══ Footer ═══ --}}
    <footer class="pw-footer">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4">
                    <div class="pw-footer-brand">
                        @if($settings && $settings->school_logo)
                            <img src="{{ asset('storage/'.$settings->school_logo) }}" alt="Logo">
                        @endif
                        <span>{{ $settings->school_name ?? 'SHAFIESTA' }}</span>
                    </div>
                    <p class="pw-footer-desc">{{ $websiteSettings['footer_text'] ?? $websiteSettings['welcome_message'] ?? 'Committed to providing quality education that empowers students to become confident, creative, and responsible global citizens.' }}</p>
                    <div class="pw-footer-social">
                        @if($websiteSettings['facebook_url'] ?? null)
                            <a href="{{ $websiteSettings['facebook_url'] }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        @endif
                        @if($websiteSettings['youtube_url'] ?? null)
                            <a href="{{ $websiteSettings['youtube_url'] }}" target="_blank" rel="noopener" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                        @endif
                        @if($websiteSettings['instagram_url'] ?? null)
                            <a href="{{ $websiteSettings['instagram_url'] }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        @endif
                        @if($websiteSettings['linkedin_url'] ?? null)
                            <a href="{{ $websiteSettings['linkedin_url'] }}" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                        @endif
                    </div>
                </div>
                <div class="col-lg-2 col-6">
                    <h5>Quick Links</h5>
                    <ul class="pw-footer-links">
                        <li><a href="{{ route('public.about') }}">About Us</a></li>
                        <li><a href="{{ route('public.teachers') }}">Teachers</a></li>
                        <li><a href="{{ route('public.news') }}">News</a></li>
                        <li><a href="{{ route('public.events') }}">Events</a></li>
                        <li><a href="{{ route('public.gallery') }}">Gallery</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-6">
                    <h5>Resources</h5>
                    <ul class="pw-footer-links">
                        <li><a href="{{ route('public.facilities') }}">Facilities</a></li>
                        <li><a href="{{ route('public.achievements') }}">Achievements</a></li>
                        <li><a href="{{ route('public.downloads') }}">Downloads</a></li>
                        <li><a href="{{ route('public.admission') }}">Admission</a></li>
                        <li><a href="{{ route('public.notices') }}">Notices</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h5>Contact Info</h5>
                    <ul class="pw-footer-contact">
                        @if($contactAddress)
                        <li><i class="bi bi-geo-alt-fill"></i> {{ $contactAddress }}</li>
                        @endif
                        @if($contactPhone)
                        <li><i class="bi bi-telephone-fill"></i> {{ $contactPhone }}</li>
                        @endif
                        @if($contactEmail)
                        <li><i class="bi bi-envelope-fill"></i> {{ $contactEmail }}</li>
                        @endif
                        <li><i class="bi bi-clock-fill"></i> {{ $websiteSettings['office_hours'] ?? 'Sunday – Thursday: 8:00 AM – 4:00 PM' }}</li>
                    </ul>
                </div>
            </div>
            <div class="pw-footer-bottom">
                &copy; {{ date('Y') }} {{ $settings->school_name ?? 'SHAFIESTA' }}. {{ $websiteSettings['footer_copyright'] ?? 'All Rights Reserved.' }}
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    (function() {
        // Header scroll
        const header = document.getElementById('pwHeader');
        window.addEventListener('scroll', function() {
            header.classList.toggle('scrolled', window.scrollY > 50);
        }, { passive: true });

        // Mobile menu
        const toggle = document.getElementById('pwMobileToggle');
        const mobile = document.getElementById('pwNavMobile');
        const overlay = document.getElementById('pwNavOverlay');
        const close = document.getElementById('pwMobileClose');
        function openMobile() { mobile.style.display = 'flex'; overlay.classList.add('active'); document.body.style.overflow = 'hidden'; }
        function closeMobile() { mobile.style.display = ''; overlay.classList.remove('active'); document.body.style.overflow = ''; }
        if (toggle) toggle.addEventListener('click', openMobile);
        if (close) close.addEventListener('click', closeMobile);
        if (overlay) overlay.addEventListener('click', closeMobile);

        // Scroll animations
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
        document.querySelectorAll('.pw-animate').forEach(function(el) { observer.observe(el); });

        // Counter animation
        function animateCounter(el) {
            const target = parseInt(el.getAttribute('data-count'));
            if (isNaN(target)) return;
            const duration = 2000;
            const step = target / (duration / 16);
            let current = 0;
            const timer = setInterval(function() {
                current += step;
                if (current >= target) { el.textContent = target.toLocaleString(); clearInterval(timer); }
                else { el.textContent = Math.floor(current).toLocaleString(); }
            }, 16);
        }
        const counterObserver = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) { animateCounter(entry.target); counterObserver.unobserve(entry.target); }
            });
        }, { threshold: 0.5 });
        document.querySelectorAll('[data-count]').forEach(function(el) { counterObserver.observe(el); });
    })();
    </script>
    @stack('scripts')
</body>
</html>
