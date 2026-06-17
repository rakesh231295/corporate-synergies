@extends('web.layouts.app')
@section('title', 'Our Team | Corporate Synergies')

@section('content')

<section class="about-hero team-hero">
    <div class="about-hero-backdrop">
        <img src="{{ asset('img/team-group.png') }}" alt="Corporate Synergies Team">
    </div>
    <div class="about-hero-overlay"></div>
    <div class="container about-hero-content">
        <span class="section-tag section-tag-light">Our People</span>
        <h1>Meet Our Team</h1>
        <p>The experienced professionals behind Corporate Synergies' trusted advisory services</p>
        <div class="about-hero-breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            <span>Our Team</span>
        </div>
    </div>
</section>

<section class="section team-leadership-section" id="leadership">
    <div class="container">
        <div class="team-section-header">
            <span class="section-tag">Leadership</span>
            <h2>Leadership Team</h2>
            <p>Our leadership brings decades of combined experience from globally recognized firms, driving excellence in every engagement.</p>
        </div>

        <div class="leadership-card-grid">
            <article class="leadership-card">
                <div class="leadership-card-image">
                    <img src="{{ asset('img/mohit.png') }}" alt="Mohit Jhunjhunwala - Founding Partner">
                </div>
                <div class="leadership-card-body">
                    <span class="leader-role-badge director-badge">Founding Partner</span>
                    <h3>Mohit Jhunjhunwala</h3>
                    <p>A Chartered Accountant, Company Secretary, and Cost Accountant with extensive experience in corporate law, finance, and taxation. He has previously worked with Ernst &amp; Young and is also an IBBI Registered Valuer.</p>
                </div>
            </article>

            <article class="leadership-card">
                <div class="leadership-card-image">
                    <img src="{{ asset('img/ashish.png') }}" alt="Ashish Agarwal - Founding Partner">
                </div>
                <div class="leadership-card-body">
                    <span class="leader-role-badge director-badge">Founding Partner</span>
                    <h3>Ashish Agarwal</h3>
                    <p>A Chartered Accountant with over 16 years of experience in corporate and international taxation, M&amp;A advisory, and investment banking. Former Director at Ernst &amp; Young.</p>
                </div>
            </article>

            <article class="leadership-card">
                <div class="leadership-card-image">
                    <img src="{{ asset('img/vijay.png') }}" alt="Vijay Binani - Founding Partner">
                </div>
                <div class="leadership-card-body">
                    <span class="leader-role-badge director-badge">Founding Partner</span>
                    <h3>Vijay Binani</h3>
                    <p>A Chartered Accountant with 15+ years of experience in audit, accounting, and financial consulting. He has worked with KPMG, EY, and global organizations across multiple industries, and has led audit projects in more than 15 countries across the globe.</p>
                </div>
            </article>
        </div>

        <div class="founding-partners-grid">
            <article class="founding-partner-card">
                <div class="founding-partner-image">
                    <img src="{{ asset('img/mohit.png') }}" alt="Vinay Binani - Founding Partner">
                </div>
                <div class="founding-partner-body">
                    <h3>Vinay Binani</h3>
                    <p>Founding Partner</p>
                </div>
            </article>
            <article class="founding-partner-card">
                <div class="founding-partner-image">
                    <img src="{{ asset('img/mohit.png') }}" alt="Anand Kumar Agarwal - Founding Partner">
                </div>
                <div class="founding-partner-body">
                    <h3>Anand Kumar Agarwal</h3>
                    <p>Founding Partner</p>
                </div>
            </article>
            <article class="founding-partner-card">
                <div class="founding-partner-image">
                    <img src="{{ asset('img/mohit.png') }}" alt="Kshitij Maheswari - Founding Partner">
                </div>
                <div class="founding-partner-body">
                    <h3>Kshitij Maheswari</h3>
                    <p>Founding Partner</p>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="section team-expertise-section">
    <div class="container">
        <div class="team-expertise-grid">
            <div class="team-expertise-copy">
                <span class="section-tag section-tag-light">Our Professionals</span>
                <h2>Our Team</h2>
                <p>Our team comprises highly qualified professionals with diverse expertise across chartered accountancy, company secretarial practice, management accounting, and specialized advisory domains. This diverse skill set allows us to approach every assignment with both technical precision and practical insight.</p>
                <div class="team-qualifications">
                    <div class="team-qual-item">
                        <div class="team-qual-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                        </div>
                        <div>
                            <strong>Chartered Accountants</strong>
                            <span>Expert financial &amp; tax advisory</span>
                        </div>
                    </div>
                    <div class="team-qual-item">
                        <div class="team-qual-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        </div>
                        <div>
                            <strong>Company Secretaries</strong>
                            <span>Corporate governance &amp; compliance</span>
                        </div>
                    </div>
                    <div class="team-qual-item">
                        <div class="team-qual-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 20V10"/><path d="M18 20V4"/><path d="M6 20v-4"/></svg>
                        </div>
                        <div>
                            <strong>Cost Accountants</strong>
                            <span>Strategic cost management</span>
                        </div>
                    </div>
                    <div class="team-qual-item">
                        <div class="team-qual-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                        </div>
                        <div>
                            <strong>Domain Specialists</strong>
                            <span>Industry-specific advisory</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="team-expertise-visual">
                <img src="{{ asset('img/2-960x720.png') }}" alt="Corporate Synergies team collaboration">
                <div class="team-expertise-badge">
                    <span class="team-badge-num">CA | CS | CMA</span>
                    <span class="team-badge-label">Expert Qualified Team</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section cta-section" id="contact">
    <div class="container cta-card">
        <div>
            <span class="section-tag section-tag-light">Join Our Team</span>
            <h2>Want to Work With Us?</h2>
            <p>We're always looking for talented professionals who share our commitment to excellence and integrity.</p>
        </div>
        <a href="{{ route('contact') }}" class="btn btn-light">Get in Touch</a>
    </div>
</section>

@endsection
