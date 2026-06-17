<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Corporate Synergies | Chartered Accountancy & Advisory')</title>
    <meta name="description" content="@yield('meta_description', 'Corporate Synergies provides trusted chartered accountancy and corporate advisory solutions across taxation, compliance, valuation, audit, and strategic business support.')">
    <meta name="keywords" content="Chartered Accountant, CA, Corporate Advisory, Taxation, GST, Income Tax, Audit, Valuation, FEMA, RBI Compliance, M&A, Corporate Structuring, India">
    <meta name="author" content="Corporate Synergies">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#0f172a">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', 'Corporate Synergies | Chartered Accountancy & Advisory')">
    <meta property="og:description" content="@yield('meta_description', 'Corporate Synergies provides trusted chartered accountancy and corporate advisory solutions.')">
    <meta property="og:image" content="{{ asset('img/Mohit-Logo-2-300x86.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    @stack('styles')
</head>
<body>

{{-- ══ HEADER ══ --}}
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="{{ route('home') }}" aria-label="Corporate Synergies home">
            <img src="{{ asset('img/Mohit-Logo-2-300x86.png') }}" alt="Corporate Synergies logo">
        </a>
        <nav class="site-nav" id="siteNav" aria-label="Main navigation">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
            <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About Us</a>

            <div class="nav-item nav-services" id="servicesMenu">
                <a href="{{ route('services') }}" class="nav-link {{ request()->routeIs('services*') ? 'active' : '' }}" id="servicesMenuToggle" aria-expanded="false" aria-haspopup="true">Our Services</a>
                <div class="nav-dropdown" aria-label="Our services submenu">
                    <a href="{{ route('services.corporate-law') }}">Corporate Law &amp; ROC Compliance</a>
                    <a href="{{ route('services.startup') }}">Startup Implementation Services</a>
                    <a href="{{ route('services.merchant-banking') }}">Merchant Banking</a>
                    <a href="{{ route('services.accounting') }}">Accounting Services</a>
                    <a href="{{ route('services.insurance') }}">Insurance Advisory</a>
                    <a href="{{ route('services.audit') }}">Audit Services</a>
                    <a href="{{ route('services.business-process') }}">Business Process &amp; Internal Control</a>
                    <a href="{{ route('services.it') }}">IT &amp; Digitalization</a>
                    <a href="{{ route('services.esg') }}">ESG Advisory</a>
                    <a href="{{ route('services.internal-audit') }}">Internal Audit</a>
                    <a href="{{ route('services.risk') }}">Risk Management</a>
                    <a href="{{ route('services.governance') }}">Corporate Governance</a>
                    <a href="{{ route('services.other-compliance') }}">Other Compliance Services</a>
                    <a href="{{ route('services.valuation') }}">Business Valuation</a>
                    <a href="{{ route('services.gst') }}">GST Services</a>
                    <a href="{{ route('services.income-tax') }}">Income Tax Services</a>
                    <a href="{{ route('services.personal-tax') }}">Personal Income Tax Services</a>
                    <a href="{{ route('services.corporate-tax') }}">Corporate Income Tax Services</a>
                    <a href="{{ route('services.rbi') }}">RBI / FEMA / Exchange Control Services</a>
                    <a href="{{ route('services.ma') }}">M&amp;A / Corporate Structuring</a>
                </div>
            </div>

            <a href="{{ route('gallery') }}" class="{{ request()->routeIs('gallery') ? 'active' : '' }}">Gallery</a>
            <a href="{{ route('team') }}" class="{{ request()->routeIs('team') ? 'active' : '' }}">Our Team</a>
            <a href="{{ route('blog') }}" class="{{ request()->routeIs('blog','blog.show') ? 'active' : '' }}">Blogs &amp; Insights</a>
            <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
            <a href="{{ route('contact') }}" class="nav-cta">Get Consultation</a>
        </nav>
        <button class="menu-toggle" id="menuToggle" aria-label="Toggle navigation" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>

<main>
@yield('content')
</main>

{{-- ══ FOOTER ══ --}}
@php
    $fs = isset($settings) ? $settings : \App\Models\SiteSetting::getAllAsArray();
@endphp
<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <img src="{{ asset('img/Mohit-Logo-2-300x86.png') }}" alt="Corporate Synergies logo" class="footer-logo">
                <p>{{ $fs['footer_tagline'] ?? 'Trusted chartered accountancy and corporate advisory services, helping growth-focused businesses navigate taxation, compliance, and strategic planning since 2014.' }}</p>
                <div class="footer-social">
                    @if(!empty($fs['facebook_url']))
                    <a href="{{ $fs['facebook_url'] }}" target="_blank" rel="noopener" aria-label="Facebook">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    @endif
                    @if(!empty($fs['linkedin_url']))
                    <a href="{{ $fs['linkedin_url'] }}" target="_blank" rel="noopener" aria-label="LinkedIn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                    </a>
                    @endif
                    @if(!empty($fs['instagram_url']))
                    <a href="{{ $fs['instagram_url'] }}" target="_blank" rel="noopener" aria-label="Instagram">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                    </a>
                    @endif
                    @if(!empty($fs['twitter_url']))
                    <a href="{{ $fs['twitter_url'] }}" target="_blank" rel="noopener" aria-label="Twitter / X">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                    @endif
                </div>
            </div>

            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('services') }}">Our Services</a></li>
                    <li><a href="{{ route('gallery') }}">Gallery</a></li>
                    <li><a href="{{ route('team') }}">Our Team</a></li>
                    <li><a href="{{ route('blog') }}">Blogs &amp; Insights</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Our Services</h4>
                <ul>
                    <li><a href="{{ route('services.corporate-law') }}">Corporate Law &amp; ROC Compliance</a></li>
                    <li><a href="{{ route('services.startup') }}">Startup Implementation Services</a></li>
                    <li><a href="{{ route('services.merchant-banking') }}">Merchant Banking</a></li>
                    <li><a href="{{ route('services.accounting') }}">Accounting Services</a></li>
                    <li><a href="{{ route('services.insurance') }}">Insurance Advisory</a></li>
                    <li><a href="{{ route('services.audit') }}">Audit Services</a></li>
                    <li><a href="{{ route('services.business-process') }}">Business Process &amp; Internal Control</a></li>
                    <li><a href="{{ route('services') }}">View More</a></li>
                </ul>
            </div>

            <div class="footer-col footer-contact">
                <h4>Get in Touch</h4>
                <ul>
                    <li>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        <span>{{ $fs['address'] ?? 'Raipur, Chhattisgarh, India' }}</span>
                    </li>
                    <li>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        <a href="tel:{{ $fs['phone'] ?? '' }}">{{ $fs['phone'] ?? '+91 98765 43210' }}</a>
                    </li>
                    <li>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        <a href="mailto:{{ $fs['email'] ?? 'info@corporatesynergies.in' }}">{{ $fs['email'] ?? 'info@corporatesynergies.in' }}</a>
                    </li>
                    <li>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        <span>{{ $fs['working_hours'] ?? 'Mon – Sat: 10:00 AM – 7:00 PM' }}</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>{{ $fs['copyright_text'] ?? '© 2024 Corporate Synergies. All Rights Reserved.' }}</p>
            <div class="footer-bottom-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Disclaimer</a>
            </div>
        </div>
    </div>
</footer>

<script src="{{ asset('js/site.js') }}"></script>
@stack('scripts')
</body>
</html>
