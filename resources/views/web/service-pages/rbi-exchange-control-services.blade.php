@extends('web.layouts.app')
@section('title', 'Rbi Exchange Control Services | Corporate Synergies')

@section('content')

<section class="about-hero">
    <div class="about-hero-backdrop">
        <img src="{{ asset('img/about-hero-bg.png') }}" alt="RBI / FEMA / Exchange Control Services">
    </div>
    <div class="about-hero-overlay"></div>
    <div class="container about-hero-content">
        <span class="section-tag section-tag-light">Our Services</span>
        <h1>RBI / FEMA<br>Exchange Control Services</h1>
        <p>Expert FEMA and RBI compliance support for foreign investment, overseas remittances, and cross-border transactions — avoiding penalties with correct and timely filings.</p>
        <div class="about-hero-breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            <a href="{{ route('services') }}">Services</a>
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            <span>RBI / FEMA / Exchange Control Services</span>
        </div>
    </div>
</section>

<div class="cl-hero-stats">
    <div class="container">
        <div class="cl-hero-stats-inner">
            <div class="cl-stat">
                <span class="cl-stat-num">FDI</span>
                <span class="cl-stat-label">Compliance</span>
            </div>
            <div class="cl-stat">
                <span class="cl-stat-num">ODI</span>
                <span class="cl-stat-label">Reporting</span>
            </div>
            <div class="cl-stat">
                <span class="cl-stat-num">ECB</span>
                <span class="cl-stat-label">Advisory</span>
            </div>
            <div class="cl-stat">
                <span class="cl-stat-num">LRS</span>
                <span class="cl-stat-label">Remittance</span>
            </div>
        </div>
    </div>
</div>

<section class="section section-light">
    <div class="container">
        <div class="cl-overview">
            <div class="cl-overview-copy">
                <span class="section-tag">Overview</span>
                <h2>Navigate FEMA Regulations Confidently</h2>
                <p>India's foreign exchange regulations under FEMA and RBI directions are complex, with significant penalties for non-compliance. Whether you are receiving foreign investment, remitting funds abroad, or structuring cross-border transactions, Corporate Synergies ensures you navigate the regulatory framework correctly.</p>
                <ul class="cl-checklist">
                    <li>Avoid FEMA penalties through correct and timely filings</li>
                    <li>Expert navigation of automatic route vs approval route requirements</li>
                    <li>Smooth cross-border transactions with compliant documentation</li>
                    <li>Compounding support to regularise past non-compliance</li>
                </ul>
                <a href="{{ route('contact') }}" class="btn btn-primary">Book a Consultation</a>
            </div>
            <div class="cl-overview-img">
                <img src="{{ asset('img/about-approach.png') }}" alt="RBI / FEMA Services">
                <div class="cl-overview-img-badge">
                    <div class="cl-overview-img-badge-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
                    </div>
                    <div>
                        <strong>Compliance First</strong>
                        <span>Penalty-free operations</span>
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
            <p>FDI/ODI compliance, ECB advisory, FEMA compounding, LRS remittance, foreign entity setup, and annual reporting.</p>
        </div>
        <div class="cl-services-grid">
            <div class="cl-service-card">
                <span class="cl-service-num">01</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/></svg></div>
                <h4>FDI Compliance<br><small style="font-weight:400;color:var(--text-light)">FC-GPR, FC-TRS, LLP filings</small></h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">02</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l8 4v6c0 5-3.5 9.5-8 10-4.5-.5-8-5-8-10V6l8-4z"/></svg></div>
                <h4>ODI Compliance<br><small style="font-weight:400;color:var(--text-light)">Annual performance reports</small></h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">03</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="M7 14l4-4 4 4 5-6"/></svg></div>
                <h4>ECB Advisory<br><small style="font-weight:400;color:var(--text-light)">External commercial borrowings</small></h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">04</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></div>
                <h4>FEMA Compounding<br><small style="font-weight:400;color:var(--text-light)">Past contraventions</small></h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">05</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
                <h4>LRS Advisory<br><small style="font-weight:400;color:var(--text-light)">Liberalised remittance scheme</small></h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">06</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg></div>
                <h4>FPI Compliance<br><small style="font-weight:400;color:var(--text-light)">Foreign portfolio investment</small></h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">07</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg></div>
                <h4>LO / BO / PO Setup<br><small style="font-weight:400;color:var(--text-light)">Foreign entity establishment</small></h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">08</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div>
                <h4>Annual Reporting<br><small style="font-weight:400;color:var(--text-light)">FLA, FIRMS filings</small></h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">09</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg></div>
                <h4>RBI Approval Applications<br><small style="font-weight:400;color:var(--text-light)">Prior approval transactions</small></h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">10</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/></svg></div>
                <h4>Cross-Border Advisory<br><small style="font-weight:400;color:var(--text-light)">Payment and repatriation</small></h4>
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
                <p>FEMA compliance for Indian and foreign companies, NRIs, and individuals with cross-border transactions.</p>
            </div>
            <div class="cl-who-cards">
                <div class="cl-who-card">
                    <div class="cl-who-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                    </div>
                    <h4>Indian Companies</h4>
                    <p>Receiving FDI or making overseas investments.</p>
                </div>
                <div class="cl-who-card">
                    <div class="cl-who-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/></svg>
                    </div>
                    <h4>Foreign Companies</h4>
                    <p>Setting up operations in India (subsidiary, LO, BO, PO).</p>
                </div>
                <div class="cl-who-card">
                    <div class="cl-who-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </div>
                    <h4>NRIs / PIOs</h4>
                    <p>With Indian investments or property holdings.</p>
                </div>
                <div class="cl-who-card">
                    <div class="cl-who-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="M7 14l4-4 4 4 5-6"/></svg></div>
                    <h4>ECB / Foreign Currency Issuers</h4>
                    <p>Companies raising external commercial borrowings.</p>
                </div>
                <div class="cl-who-card">
                    <div class="cl-who-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg></div>
                    <h4>LRS Remitters</h4>
                    <p>Individuals remitting for education, travel, or investment.</p>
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
                <p>Specialised FEMA practice with RBI liaison experience, proven track record across 300+ FDI/ODI transactions, and compounding success.</p>
                <a href="{{ route('contact') }}" class="btn btn-primary">Schedule a Free Call</a>
            </div>
            <div class="cl-why-list">
                <div class="cl-why-row">
                    <span class="cl-why-row-num">01</span>
                    <div>
                        <h4>Specialised FEMA Practice</h4>
                        <p>Specialised FEMA practice with RBI liaison experience.</p>
                    </div>
                </div>
                <div class="cl-why-row">
                    <span class="cl-why-row-num">02</span>
                    <div>
                        <h4>Extensive Experience</h4>
                        <p>Experience across 300+ FDI/ODI transactions.</p>
                    </div>
                </div>
                <div class="cl-why-row">
                    <span class="cl-why-row-num">03</span>
                    <div>
                        <h4>Compounding Success</h4>
                        <p>Compounding success track record for past contraventions.</p>
                    </div>
                </div>
                <div class="cl-why-row">
                    <span class="cl-why-row-num">04</span>
                    <div>
                        <h4>Integrated Practices</h4>
                        <p>Integrated with our tax, legal, and transaction advisory practices.</p>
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
            <p>Quick answers to common FEMA questions about penalties, FDI routes, and FC-GPR filings.</p>
        </div>
        <div class="sd-faq-list">
            <div class="sd-faq-item">
                <button class="sd-faq-q" aria-expanded="false">
                    What is the penalty for FEMA non-compliance?
                    <svg class="sd-faq-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                </button>
                <div class="sd-faq-a">
                    Penalty can be up to three times the amount involved in the contravention, or INR 2 lakh where the amount is not quantifiable. Compounding (settlement) applications can be filed with RBI.
                </div>
            </div>
            <div class="sd-faq-item">
                <button class="sd-faq-q" aria-expanded="false">
                    Is RBI approval needed for all FDI?
                    <svg class="sd-faq-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                </button>
                <div class="sd-faq-a">
                    Most FDI comes through the automatic route (no prior RBI approval). Certain sectors have conditions or require government/RBI approval.
                </div>
            </div>
            <div class="sd-faq-item">
                <button class="sd-faq-q" aria-expanded="false">
                    What is FC-GPR?
                    <svg class="sd-faq-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                </button>
                <div class="sd-faq-a">
                    Form FC-GPR is the RBI reporting form filed when an Indian company issues shares to a non-resident investor. It must be filed within 30 days of share allotment.
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section cta-section">
    <div class="container cta-card">
        <div>
            <span class="section-tag section-tag-light">Get Started</span>
            <h2>Need FEMA Compliance or RBI Approval Support?</h2>
            <p>Get expert guidance on FDI, ODI, ECB, and FEMA filings with Corporate Synergies.</p>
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
