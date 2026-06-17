@extends('web.layouts.app')
@section('title', 'Startup Implementation Services | Corporate Synergies')

@section('content')

<section class="about-hero">
    <div class="about-hero-backdrop">
        <img src="{{ asset('img/start-up-cfo-services.png') }}" alt="Startup Implementation Services">
    </div>
    <div class="about-hero-overlay"></div>
    <div class="container about-hero-content">
        <span class="section-tag section-tag-light">Our Services</span>
        <h1>Startup Implementation<br>Services</h1>
        <p>From incorporation to compliance readiness — a comprehensive startup implementation package covering legal, tax, accounting, registrations, and investor-ready documentation.</p>
        <div class="about-hero-breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            <a href="{{ route('services') }}">Services</a>
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            <span>Startup Implementation Services</span>
        </div>
    </div>
</section>

<div class="cl-hero-stats">
    <div class="container">
        <div class="cl-hero-stats-inner">
            <div class="cl-stat">
                <span class="cl-stat-num">200+</span>
                <span class="cl-stat-label">Startup Implementations</span>
            </div>
            <div class="cl-stat">
                <span class="cl-stat-num">7–10</span>
                <span class="cl-stat-label">Days Incorporation (Typical)</span>
            </div>
            <div class="cl-stat">
                <span class="cl-stat-num">Startup India</span>
                <span class="cl-stat-label">DPIIT Recognition Support</span>
            </div>
            <div class="cl-stat">
                <span class="cl-stat-num">Investor-Ready</span>
                <span class="cl-stat-label">Docs &amp; Financial Model</span>
            </div>
        </div>
    </div>
</div>

<section class="section section-light">
    <div class="container">
        <div class="cl-overview">
            <div class="cl-overview-copy">
                <span class="section-tag">Overview</span>
                <h2>Launch Strong from Day 1</h2>
                <p>Launching a startup involves more than a great idea — it requires the right legal structure, regulatory registrations, financial systems, and compliance framework from Day 1.</p>
                <p>Corporate Synergies provides a comprehensive startup implementation package that takes you from concept to operational readiness, including government recognition under Startup India, tax exemptions, and investor-ready documentation.</p>
                <ul class="cl-checklist">
                    <li>Single-window setup — legal, tax, accounting, and compliance in one engagement</li>
                    <li>Investor-ready documentation from Day 1</li>
                    <li>Government incentive maximisation (Startup India, MSME, tax holidays)</li>
                    <li>Avoid costly restructuring later by getting it right the first time</li>
                </ul>
                <a href="{{ route('contact') }}" class="btn btn-primary">Book a Consultation</a>
            </div>
            <div class="cl-overview-img">
                <img src="{{ asset('img/start-up-cfo-services.png') }}" alt="Startup Implementation Services">
                <div class="cl-overview-img-badge">
                    <div class="cl-overview-img-badge-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    </div>
                    <div>
                        <strong>Fast Turnaround</strong>
                        <span>Incorporation in 7–10 days</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="team-section-header" style="margin-bottom:52px;">
            <span class="section-tag">What We Cover</span>
            <h2>Services Include</h2>
            <p>A complete implementation package that prepares your startup for compliance, operations, and fundraising.</p>
        </div>
        <div class="cl-services-grid">
            <div class="cl-service-card">
                <span class="cl-service-num">01</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg></div>
                <h4>Entity Selection &amp; Incorporation<br><small style="font-weight:400;color:var(--text-light)">Pvt Ltd, LLP, OPC</small></h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">02</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div>
                <h4>Startup India Recognition<br><small style="font-weight:400;color:var(--text-light)">DPIIT Registration</small></h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">03</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg></div>
                <h4>Tax Exemption Applications<br><small style="font-weight:400;color:var(--text-light)">Section 80-IAC, Angel Tax Exemption</small></h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">04</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg></div>
                <h4>MSME / Udyam Registration</h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">05</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 7H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg></div>
                <h4>GST Registration &amp; Initial Setup</h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">06</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg></div>
                <h4>Agreements &amp; ESOP Structuring<br><small style="font-weight:400;color:var(--text-light)">Founders’ Agreement, SHA, ESOP</small></h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">07</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3h18v18H3z"/><path d="M8 7h8"/><path d="M8 11h8"/><path d="M8 15h5"/></svg></div>
                <h4>Accounting System Setup<br><small style="font-weight:400;color:var(--text-light)">Chart of Accounts (Tally / Zoho)</small></h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">08</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="20" x2="12" y2="10"/><line x1="18" y1="20" x2="18" y2="4"/><line x1="6" y1="20" x2="6" y2="16"/></svg></div>
                <h4>MIS Preparation &amp; Reporting</h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">09</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="M7 14l4-4 4 4 5-6"/></svg></div>
                <h4>Pitch Deck Model &amp; Valuation</h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">10</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg></div>
                <h4>Compliance Calendar &amp; Handholding<br><small style="font-weight:400;color:var(--text-light)">First-year support</small></h4>
            </div>
        </div>
    </div>
</section>

<section class="section section-light">
    <div class="container">
        <div class="team-section-header" style="margin-bottom:52px;">
            <span class="section-tag">Why It Matters</span>
            <h2>Key Benefits</h2>
            <p>Set up correctly from the beginning to move faster, raise capital confidently, and stay compliant.</p>
        </div>
        <div class="cl-benefits-strip">
            <div class="cl-benefit">
                <div class="cl-benefit-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                </div>
                <h4>Single-Window Setup</h4>
                <p>Legal, tax, accounting, and compliance in one engagement.</p>
            </div>
            <div class="cl-benefit">
                <div class="cl-benefit-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                </div>
                <h4>Investor-Ready Documentation</h4>
                <p>Founder and shareholder documentation structured from Day 1.</p>
            </div>
            <div class="cl-benefit">
                <div class="cl-benefit-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
                </div>
                <h4>Incentives Maximisation</h4>
                <p>Startup India, MSME benefits, and tax holiday/exemption support.</p>
            </div>
            <div class="cl-benefit">
                <div class="cl-benefit-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                </div>
                <h4>Right Structure from the Start</h4>
                <p>Avoid costly restructuring later by getting the setup right upfront.</p>
            </div>
        </div>
    </div>
</section>

<section class="section section-accent-navy">
    <div class="container">
        <div class="cl-who-layout">
            <div class="cl-who-copy">
                <span class="section-tag section-tag-light">Ideal For</span>
                <h2>Who Can Benefit</h2>
                <p>Support built for founders and organisations that need startup implementation partners.</p>
            </div>
            <div class="cl-who-cards">
                <div class="cl-who-card">
                    <div class="cl-who-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </div>
                    <h4>Founders</h4>
                    <p>First-time founders and serial entrepreneurs.</p>
                </div>
                <div class="cl-who-card">
                    <div class="cl-who-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                    </div>
                    <h4>Incubators &amp; Accelerators</h4>
                    <p>Implementation partners for portfolio companies.</p>
                </div>
                <div class="cl-who-card">
                    <div class="cl-who-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                    </div>
                    <h4>NRIs &amp; Foreign Nationals</h4>
                    <p>Setting up Indian operations.</p>
                </div>
                <div class="cl-who-card">
                    <div class="cl-who-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                    </div>
                    <h4>Family Businesses</h4>
                    <p>Spinning off new ventures.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="cl-why-layout">
            <div class="cl-why-copy">
                <span class="section-tag">Our Edge</span>
                <h2>Why Choose Corporate Synergies</h2>
                <p>Dedicated startup desk, structured implementation, and continued support through compliance and CFO-as-a-service options.</p>
                <a href="{{ route('contact') }}" class="btn btn-primary">Schedule a Free Call</a>
            </div>
            <div class="cl-why-list">
                <div class="cl-why-row">
                    <span class="cl-why-row-num">01</span>
                    <div>
                        <h4>Dedicated Startup Desk</h4>
                        <p>Fast turnaround with incorporation typically completed in 7–10 working days.</p>
                    </div>
                </div>
                <div class="cl-why-row">
                    <span class="cl-why-row-num">02</span>
                    <div>
                        <h4>Fundraising Ecosystem Relationships</h4>
                        <p>Relationships with incubators, angel networks, and VCs.</p>
                    </div>
                </div>
                <div class="cl-why-row">
                    <span class="cl-why-row-num">03</span>
                    <div>
                        <h4>Implementation Experience</h4>
                        <p>Experience across 200+ startup implementations.</p>
                    </div>
                </div>
                <div class="cl-why-row">
                    <span class="cl-why-row-num">04</span>
                    <div>
                        <h4>Post-Setup Support</h4>
                        <p>Post-setup ongoing compliance and CFO-as-a-service options.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container" style="max-width:860px;">
        <div class="team-section-header" style="margin-bottom:48px;">
            <span class="section-tag">FAQs</span>
            <h2>Frequently Asked Questions</h2>
            <p>Quick answers to common questions about startup implementation and early-stage compliance.</p>
        </div>
        <div class="sd-faq-list">
            <div class="sd-faq-item">
                <button class="sd-faq-q" aria-expanded="false">
                    How long does it take to incorporate a company?
                    <svg class="sd-faq-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                </button>
                <div class="sd-faq-a">
                    Typically 7–10 working days from submission of all documents, subject to MCA processing times.
                </div>
            </div>
            <div class="sd-faq-item">
                <button class="sd-faq-q" aria-expanded="false">
                    What is the benefit of Startup India recognition?
                    <svg class="sd-faq-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                </button>
                <div class="sd-faq-a">
                    Tax holiday (Section 80-IAC), self-certification for labour and environmental laws, fast-tracked patent examination, and access to Fund of Funds.
                </div>
            </div>
            <div class="sd-faq-item">
                <button class="sd-faq-q" aria-expanded="false">
                    Can the firm also provide valuation and investors?
                    <svg class="sd-faq-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                </button>
                <div class="sd-faq-a">
                    Yes. We also help the client in providing valuation services and engaging with venture capital firms and investors for fund-raising.
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section cta-section">
    <div class="container cta-card">
        <div>
            <span class="section-tag section-tag-light">Get Started</span>
            <h2>Ready to Implement Your Startup the Right Way?</h2>
            <p>Set up your company, registrations, financial systems, and compliance framework with Corporate Synergies — and launch with confidence.</p>
        </div>
        <a href="{{ route('contact') }}" class="btn btn-light">Schedule a Consultation</a>
    </div>
</section>

@endsection

@push('scripts')
<script>
document.querySelectorAll('.sd-faq-q').forEach(function(btn){btn.addEventListener('click',function(){var e=this.getAttribute('aria-expanded')=='true';document.querySelectorAll('.sd-faq-q').forEach(function(b){b.setAttribute('aria-expanded','false');b.nextElementSibling.classList.remove('open')});if(!e){this.setAttribute('aria-expanded','true');this.nextElementSibling.classList.add('open')}})});
</script>
@endpush
