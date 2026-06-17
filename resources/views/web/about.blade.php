@extends('web.layouts.app')
@section('title', 'About Us | Corporate Synergies')

@section('content')

<!-- ═══ About Hero ═══ -->
<section class="about-hero">
    <div class="about-hero-backdrop">
        <img src="{{ asset('img/about-hero-bg.png') }}" alt="Corporate Synergies Office">
    </div>
    <div class="about-hero-overlay"></div>
    <div class="container about-hero-content">
        <span class="section-tag section-tag-light">Who We Are</span>
        <h1>About Corporate Synergies</h1>
        <p>A trusted Chartered Accountancy and business or management advisory firm delivering customized solutions for real business challenges.</p>
        <div class="about-hero-breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            <span>About Us</span>
        </div>
    </div>
</section>

<!-- ═══ 2.1 Introduction ═══ -->
<section class="section about-intro-section" id="introduction">
    <div class="container">
        <div class="about-intro-grid">
            <div class="about-intro-copy">
                <span class="section-tag">Introduction</span>
                <h2>About Corporate Synergies</h2>
                <p>Corporate Synergies is a trusted Chartered Accountancy and business or management advisory firm offering a wide spectrum of services including corporate law advisory, taxes, due diligence, audit &amp; assurance, insolvency &amp; bankruptcy and startup support.</p>
                <p>Since its inception in <strong>2026</strong>, the firm has consistently focused on delivering high-quality, customized solutions that address real business challenges.</p>
                <div class="about-intro-highlights">
                    <div class="about-highlight-item">
                        <div class="about-highlight-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        </div>
                        <div>
                            <strong>Established 2026</strong>
                            <span>High-quality customized solutions</span>
                        </div>
                    </div>
                    <div class="about-highlight-item">
                        <div class="about-highlight-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        </div>
                        <div>
                            <strong>Multi-State Presence</strong>
                            <span>Pan-India advisory coverage</span>
                        </div>
                    </div>
                    <div class="about-highlight-item">
                        <div class="about-highlight-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        </div>
                        <div>
                            <strong>Advisory Expertise</strong>
                            <span>Business and management support</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="about-intro-visual">
                <img src="{{ asset('img/1-960x720.png') }}" alt="Corporate Synergies team at work">
                <div class="about-intro-badge">
                    <span class="about-badge-number">15+</span>
                    <span class="about-badge-text">Years of<br>Expertise</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ═══ 2.2 Our Approach ═══ -->
<section class="section about-approach-section">
    <div class="container">
        <div class="about-approach-grid">
            <div class="about-approach-visual">
                <img src="{{ asset('img/about-approach.png') }}" alt="Our consulting approach">
            </div>
            <div class="about-approach-copy">
                <span class="section-tag">How We Work</span>
                <h2>Our Approach</h2>
                <p>We believe in combining technical expertise with practical understanding. Every engagement is approached with a focus on clarity, compliance, and long-term impact, ensuring that our clients receive solutions that are both effective and sustainable.</p>
                <div class="approach-pillars">
                    <div class="approach-pillar">
                        <div class="approach-pillar-num">01</div>
                        <div>
                            <strong>Clarity First</strong>
                            <span>We simplify complex regulations into clear, actionable guidance</span>
                        </div>
                    </div>
                    <div class="approach-pillar">
                        <div class="approach-pillar-num">02</div>
                        <div>
                            <strong>Compliance Driven</strong>
                            <span>Every solution is rooted in full regulatory compliance</span>
                        </div>
                    </div>
                    <div class="approach-pillar">
                        <div class="approach-pillar-num">03</div>
                        <div>
                            <strong>Long-term Impact</strong>
                            <span>We design strategies that create lasting business value</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ═══ 2.3 Vision & Mission ═══ -->
<section class="section about-vm-section">
    <div class="container">
        <div class="about-vm-header">
            <span class="section-tag section-tag-light">Our Purpose</span>
            <h2>Vision &amp; Mission</h2>
        </div>
        <div class="about-vm-grid">
            <div class="about-vm-card about-vision-card">
                <div class="about-vm-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                </div>
                <h3>Our Vision</h3>
                <p>To build a firm that businesses rely on not just for compliance, but for clear, strategic guidance that enables sustainable growth and strategic decision-making.</p>
                <div class="vm-accent-line"></div>
            </div>
            <div class="about-vm-card about-mission-card">
                <div class="about-vm-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                </div>
                <h3>Our Mission</h3>
                <p>To deliver practical, insight-driven advisory and compliance solutions, combining technical expertise with real-world understanding, so clients can navigate complexities with clarity, control, and trust.</p>
                <div class="vm-accent-line"></div>
            </div>
        </div>
    </div>
</section>

<!-- ═══ 2.4 Core Values ═══ -->
<section class="section about-values-section">
    <div class="container">
        <div class="about-values-header">
            <span class="section-tag">What Defines Us</span>
            <h2>Core Values</h2>
            <p>The principles that guide every decision, every engagement, and every relationship we build.</p>
        </div>
        <div class="about-values-grid">
            <div class="about-value-card">
                <div class="about-value-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <h3>Integrity</h3>
                <p>We uphold the highest ethical standards in every engagement, earning trust through honest and principled practice.</p>
            </div>
            <div class="about-value-card">
                <div class="about-value-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                </div>
                <h3>Transparency</h3>
                <p>Clear communication and openness drive our client relationships. No hidden agendas — just straightforward guidance.</p>
            </div>
            <div class="about-value-card">
                <div class="about-value-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                </div>
                <h3>Professionalism</h3>
                <p>We deliver excellence through deep expertise, meticulous attention to detail, and a commitment to quality in everything we do.</p>
            </div>
            <div class="about-value-card">
                <div class="about-value-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                </div>
                <h3>Accountability</h3>
                <p>We take ownership of outcomes, standing behind our advice and ensuring measurable results for every client.</p>
            </div>
        </div>
    </div>
</section>

<!-- ═══ 2.5 Growth & Presence ═══ -->
<section class="section about-growth-section">
    <div class="container">
        <div class="about-growth-grid">
            <div class="about-growth-copy">
                <span class="section-tag section-tag-light">Our Journey</span>
                <h2>Growth &amp; Presence</h2>
                <p>Over the years, Corporate Synergies has expanded its presence across multiple states, building a strong network of professionals and clients. The firm continues to grow by maintaining high standards of service and fostering long-term relationships.</p>
                <div class="about-growth-stats">
                    <div class="about-growth-stat">
                        <span class="growth-stat-num">15+</span>
                        <span class="growth-stat-label">Years of Expertise</span>
                    </div>
                    <div class="about-growth-stat">
                        <span class="growth-stat-num">50+</span>
                        <span class="growth-stat-label">Clients Served</span>
                    </div>
                    <div class="about-growth-stat">
                        <span class="growth-stat-num">Multi</span>
                        <span class="growth-stat-label">Country Exposure</span>
                    </div>
                    <div class="about-growth-stat">
                        <span class="growth-stat-num">Multi</span>
                        <span class="growth-stat-label">State Presence</span>
                    </div>
                </div>
            </div>
            <div class="about-growth-visual">
                <img src="{{ asset('img/about-growth.png') }}" alt="Corporate Synergies growth and expansion">
            </div>
        </div>
    </div>
</section>

<!-- ═══ CTA ═══ -->
<section class="section cta-section" id="contact">
    <div class="container cta-card">
        <div>
            <span class="section-tag section-tag-light">Partner With Us</span>
            <h2>Ready to Get Started?</h2>
            <p>Connect with us for professional advisory, compliance, and strategic support tailored to your business needs.</p>
        </div>
        <a href="{{ route('contact') }}" class="btn btn-light">Book a Consultation</a>
    </div>
</section>

@endsection
