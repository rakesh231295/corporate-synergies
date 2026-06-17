@extends('web.layouts.app')
@section('title', 'Business Valuation | Corporate Synergies')

@section('content')

<section class="about-hero">
    <div class="about-hero-backdrop">
        <img src="{{ asset('img/business-valuation_.png') }}" alt="Business Valuation">
    </div>
    <div class="about-hero-overlay"></div>
    <div class="container about-hero-content">
        <span class="section-tag section-tag-light">Our Services</span>
        <h1>Business Valuation</h1>
        <p>Independent, defensible valuation reports for M&amp;A, fundraising, regulatory compliance, and financial reporting — backed by globally accepted methodologies.</p>
        <div class="about-hero-breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            <a href="{{ route('services') }}">Services</a>
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            <span>Business Valuation</span>
        </div>
    </div>
</section>

<div class="cl-hero-stats">
    <div class="container">
        <div class="cl-hero-stats-inner">
            <div class="cl-stat">
                <span class="cl-stat-num">IBBI</span>
                <span class="cl-stat-label">Registered Valuers</span>
            </div>
            <div class="cl-stat">
                <span class="cl-stat-num">DCF</span>
                <span class="cl-stat-label">Multiples / NAV</span>
            </div>
            <div class="cl-stat">
                <span class="cl-stat-num">Ind AS</span>
                <span class="cl-stat-label">PPA / Impairment</span>
            </div>
            <div class="cl-stat">
                <span class="cl-stat-num">FEMA</span>
                <span class="cl-stat-label">Pricing Compliance</span>
            </div>
        </div>
    </div>
</div>

<section class="section section-light">
    <div class="container">
        <div class="cl-overview">
            <div class="cl-overview-copy">
                <span class="section-tag">Overview</span>
                <h2>Valuations Built to Withstand Scrutiny</h2>
                <p>Whether for M&amp;A, fundraising, regulatory compliance, or financial reporting, an accurate and defensible business valuation is critical. Corporate Synergies provides independent valuation services backed by globally accepted methodologies, certified professionals, and deep industry knowledge.</p>
                <ul class="cl-checklist">
                    <li>IBBI-registered valuer credentials for statutory acceptance</li>
                    <li>Defensible reports accepted by tax authorities, NCLT, courts, and regulators</li>
                    <li>Multiple methodology approach for triangulated, robust conclusions</li>
                    <li>Fast turnaround without compromising rigour</li>
                </ul>
                <a href="{{ route('contact') }}" class="btn btn-primary">Book a Consultation</a>
            </div>
            <div class="cl-overview-img">
                <img src="{{ asset('img/business-valuation_.png') }}" alt="Business Valuation Services">
                <div class="cl-overview-img-badge">
                    <div class="cl-overview-img-badge-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
                    </div>
                    <div>
                        <strong>Defensible</strong>
                        <span>Reports that hold up</span>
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
            <p>Valuations across transactions, reporting, regulatory compliance, and tax requirements.</p>
        </div>
        <div class="cl-services-grid">
            <div class="cl-service-card">
                <span class="cl-service-num">01</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="M7 14l4-4 4 4 5-6"/></svg></div>
                <h4>Enterprise Valuation<br><small style="font-weight:400;color:var(--text-light)">DCF, multiples, NAV</small></h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">02</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 7H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg></div>
                <h4>Equity / Share Valuation<br><small style="font-weight:400;color:var(--text-light)">Transactions, ESOP, tax</small></h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">03</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l3 7 7 3-7 3-3 7-3-7-7-3 7-3 3-7z"/></svg></div>
                <h4>Intangible Asset Valuation<br><small style="font-weight:400;color:var(--text-light)">Brand, patents, tech</small></h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">04</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg></div>
                <h4>Purchase Price Allocation<br><small style="font-weight:400;color:var(--text-light)">Ind AS 103</small></h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">05</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
                <h4>Impairment Testing<br><small style="font-weight:400;color:var(--text-light)">Ind AS 36</small></h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">06</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div>
                <h4>Fairness Opinions<br><small style="font-weight:400;color:var(--text-light)">RPTs and mergers</small></h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">07</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7"/><path d="M9 22V12h6v10"/></svg></div>
                <h4>NCLT Schemes<br><small style="font-weight:400;color:var(--text-light)">Arrangements and mergers</small></h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">08</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/></svg></div>
                <h4>FEMA Valuation<br><small style="font-weight:400;color:var(--text-light)">Share transfer / pricing</small></h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">09</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg></div>
                <h4>Startup Valuation<br><small style="font-weight:400;color:var(--text-light)">Angel to Series A–C</small></h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">10</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 1v22"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7H14a3.5 3.5 0 0 1 0 7H6"/></svg></div>
                <h4>Tax Valuation Certificates<br><small style="font-weight:400;color:var(--text-light)">56, 50CA, 11UA</small></h4>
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
                <p>Valuation services for transactions, fundraising, ESOPs, compliance, and fairness opinions.</p>
            </div>
            <div class="cl-who-cards">
                <div class="cl-who-card">
                    <div class="cl-who-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="M7 14l4-4 4 4 5-6"/></svg>
                    </div>
                    <h4>M&amp;A / Restructuring</h4>
                    <p>Demerger, restructuring, and transaction valuations.</p>
                </div>
                <div class="cl-who-card">
                    <div class="cl-who-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                    </div>
                    <h4>Startups Fundraising</h4>
                    <p>Valuation support for angel and institutional fundraising rounds.</p>
                </div>
                <div class="cl-who-card">
                    <div class="cl-who-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 7H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                    </div>
                    <h4>ESOP / Preferential Issues</h4>
                    <p>Share valuation for ESOPs, sweat equity, and preferential allotments.</p>
                </div>
                <div class="cl-who-card">
                    <div class="cl-who-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/></svg>
                    </div>
                    <h4>Tax / FEMA Compliance</h4>
                    <p>Valuations for Section 56 and FEMA pricing compliance.</p>
                </div>
                <div class="cl-who-card">
                    <div class="cl-who-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    </div>
                    <h4>Fairness Opinions</h4>
                    <p>Listed and unlisted companies requiring fairness opinions.</p>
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
                <p>IBBI-registered valuers with strong transaction experience and multidisciplinary support across valuation, tax, legal, and advisory.</p>
                <a href="{{ route('contact') }}" class="btn btn-primary">Schedule a Free Call</a>
            </div>
            <div class="cl-why-list">
                <div class="cl-why-row">
                    <span class="cl-why-row-num">01</span>
                    <div>
                        <h4>IBBI-Registered Valuers</h4>
                        <p>Registered valuers with Securities or Financial Assets specialisation.</p>
                    </div>
                </div>
                <div class="cl-why-row">
                    <span class="cl-why-row-num">02</span>
                    <div>
                        <h4>500+ Engagements</h4>
                        <p>Experience across 500+ valuation engagements.</p>
                    </div>
                </div>
                <div class="cl-why-row">
                    <span class="cl-why-row-num">03</span>
                    <div>
                        <h4>Multidisciplinary Team</h4>
                        <p>Valuation, tax, legal, and transaction advisory under one roof.</p>
                    </div>
                </div>
                <div class="cl-why-row">
                    <span class="cl-why-row-num">04</span>
                    <div>
                        <h4>Regulatory-Ready Reports</h4>
                        <p>Reports designed to withstand regulatory and judicial scrutiny.</p>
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
            <p>Quick answers to common questions about valuation methods and regulatory requirements.</p>
        </div>
        <div class="sd-faq-list">
            <div class="sd-faq-item">
                <button class="sd-faq-q" aria-expanded="false">
                    Which valuation method do you use?
                    <svg class="sd-faq-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                </button>
                <div class="sd-faq-a">
                    We use multiple methods (DCF, comparable companies, comparable transactions, NAV) and triangulate to arrive at a supportable conclusion. The primary method depends on the purpose and nature of the business.
                </div>
            </div>
            <div class="sd-faq-item">
                <button class="sd-faq-q" aria-expanded="false">
                    Is a registered valuer mandatory?
                    <svg class="sd-faq-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                </button>
                <div class="sd-faq-a">
                    Yes, for Companies Act purposes (mergers, demergers, share issuance, buyback) the valuation must be done by an IBBI-registered valuer.
                </div>
            </div>
            <div class="sd-faq-item">
                <button class="sd-faq-q" aria-expanded="false">
                    How long does a valuation take?
                    <svg class="sd-faq-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                </button>
                <div class="sd-faq-a">
                    Typically 2–4 weeks from receipt of all data, depending on complexity.
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section cta-section">
    <div class="container cta-card">
        <div>
            <span class="section-tag section-tag-light">Get Started</span>
            <h2>Need a Valuation Report You Can Defend?</h2>
            <p>Get robust, regulator-ready valuation reports for transactions, reporting, and compliance from Corporate Synergies.</p>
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
