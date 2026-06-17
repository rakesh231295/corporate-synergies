@extends('web.layouts.app')
@section('title', 'Risk Management | Corporate Synergies')

@section('content')

<section class="about-hero">
    <div class="about-hero-backdrop">
        <img src="{{ asset('img/about-approach.png') }}" alt="Risk Management">
    </div>
    <div class="about-hero-overlay"></div>
    <div class="container about-hero-content">
        <span class="section-tag section-tag-light">Our Services</span>
        <h1>Risk Management</h1>
        <p>Structured risk frameworks, risk registers, and board-ready reporting to help you identify, assess, and manage enterprise risks proactively.</p>
        <div class="about-hero-breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            <a href="{{ route('services') }}">Services</a>
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            <span>Risk Management</span>
        </div>
    </div>
</section>

<div class="cl-hero-stats">
    <div class="container">
        <div class="cl-hero-stats-inner">
            <div class="cl-stat">
                <span class="cl-stat-num">ERM</span>
                <span class="cl-stat-label">Framework Design</span>
            </div>
            <div class="cl-stat">
                <span class="cl-stat-num">Heatmap</span>
                <span class="cl-stat-label">Likelihood &amp; Impact</span>
            </div>
            <div class="cl-stat">
                <span class="cl-stat-num">BCP</span>
                <span class="cl-stat-label">DR Planning</span>
            </div>
            <div class="cl-stat">
                <span class="cl-stat-num">Board</span>
                <span class="cl-stat-label">Risk Reporting</span>
            </div>
        </div>
    </div>
</div>

<section class="section section-light">
    <div class="container">
        <div class="cl-overview">
            <div class="cl-overview-copy">
                <span class="section-tag">Overview</span>
                <h2>Identify Risks Early. Protect Enterprise Value.</h2>
                <p>Every business faces risks — strategic, operational, financial, regulatory, and reputational. The question is whether those risks are being identified, assessed, and managed proactively. Corporate Synergies helps organisations build a structured risk management framework that enables informed decision-making and protects enterprise value.</p>
                <ul class="cl-checklist">
                    <li>Proactive risk identification before risks becomes incidents</li>
                    <li>Board-level risk visibility through structured risk reporting</li>
                    <li>Regulatory compliance: SEBI, Companies Act, and RBI risk management requirements</li>
                    <li>Protect enterprise value and stakeholder confidence</li>
                </ul>
                <a href="{{ route('contact') }}" class="btn btn-primary">Book a Consultation</a>
            </div>
            <div class="cl-overview-img">
                <img src="{{ asset('img/about-approach.png') }}" alt="Risk Management Services">
                <div class="cl-overview-img-badge">
                    <div class="cl-overview-img-badge-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
                    </div>
                    <div>
                        <strong>Structured ERM</strong>
                        <span>Register + reporting</span>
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
            <p>Risk frameworks, registers, assessments, mitigation planning, and governance reporting.</p>
        </div>
        <div class="cl-services-grid">
            <div class="cl-service-card">
                <span class="cl-service-num">01</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg></div>
                <h4>ERM Framework Design</h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">02</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg></div>
                <h4>Risk Identification &amp; Register</h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">03</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="20" x2="12" y2="10"/><line x1="18" y1="20" x2="18" y2="4"/><line x1="6" y1="20" x2="6" y2="16"/></svg></div>
                <h4>Risk Assessment &amp; Heatmaps<br><small style="font-weight:400;color:var(--text-light)">Likelihood, impact</small></h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">04</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></div>
                <h4>Risk Appetite &amp; Tolerance</h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">05</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></div>
                <h4>Mitigation Strategy &amp; Action Plans</h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">06</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></div>
                <h4>BCP &amp; DR Planning</h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">07</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div>
                <h4>Regulatory Risk Mapping<br><small style="font-weight:400;color:var(--text-light)">Compliance risk assessment</small></h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">08</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
                <h4>Board &amp; Committee Reporting<br><small style="font-weight:400;color:var(--text-light)">RMC reporting</small></h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">09</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg></div>
                <h4>Periodic Risk Reviews<br><small style="font-weight:400;color:var(--text-light)">Register updates</small></h4>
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
                <p>Risk management support for listed entities, IPO readiness, manufacturing risk environments, and regulated financial services.</p>
            </div>
            <div class="cl-who-cards">
                <div class="cl-who-card">
                    <div class="cl-who-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l8 4v6c0 5-3.5 9.5-8 10-4.5-.5-8-5-8-10V6l8-4z"/></svg>
                    </div>
                    <h4>Listed Companies</h4>
                    <p>Risk Management Committee requirements under SEBI LODR.</p>
                </div>
                <div class="cl-who-card">
                    <div class="cl-who-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                    </div>
                    <h4>IPO Readiness</h4>
                    <p>Risk maturity expected by investors during IPO preparation.</p>
                </div>
                <div class="cl-who-card">
                    <div class="cl-who-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                    </div>
                    <h4>Manufacturing Companies</h4>
                    <p>Operational, safety, and supply chain risks across plants.</p>
                </div>
                <div class="cl-who-card">
                    <div class="cl-who-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 10h18"/><path d="M7 15h1"/><path d="M11 15h2"/><path d="M16 15h1"/><path d="M5 6h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2z"/></svg>
                    </div>
                    <h4>Financial Services Firms</h4>
                    <p>Entities subject to RBI risk management guidelines.</p>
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
                <p>Business-relevant risk registers and practical implementation — integrated with internal audit, insurance, and governance practices.</p>
                <a href="{{ route('contact') }}" class="btn btn-primary">Schedule a Free Call</a>
            </div>
            <div class="cl-why-list">
                <div class="cl-why-row">
                    <span class="cl-why-row-num">01</span>
                    <div>
                        <h4>Integrated Practices</h4>
                        <p>Integration with our internal audit, insurance, and governance practices.</p>
                    </div>
                </div>
                <div class="cl-why-row">
                    <span class="cl-why-row-num">02</span>
                    <div>
                        <h4>Practical Risk Registers</h4>
                        <p>Business-relevant risk registers — not academic exercises.</p>
                    </div>
                </div>
                <div class="cl-why-row">
                    <span class="cl-why-row-num">03</span>
                    <div>
                        <h4>Cross-Sector Experience</h4>
                        <p>Experience across manufacturing, technology, and infrastructure sectors.</p>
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
            <p>Quick answers to common questions about ERM and risk governance.</p>
        </div>
        <div class="sd-faq-list">
            <div class="sd-faq-item">
                <button class="sd-faq-q" aria-expanded="false">
                    Is a Risk Management Committee mandatory?
                    <svg class="sd-faq-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                </button>
                <div class="sd-faq-a">
                    Yes, for the top 1,000 listed companies under SEBI LODR. It is also good governance for large unlisted companies.
                </div>
            </div>
            <div class="sd-faq-item">
                <button class="sd-faq-q" aria-expanded="false">
                    What is a risk appetite statement?
                    <svg class="sd-faq-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                </button>
                <div class="sd-faq-a">
                    It defines the level and type of risk an organisation is willing to accept in pursuit of its strategic objectives.
                </div>
            </div>
            <div class="sd-faq-item">
                <button class="sd-faq-q" aria-expanded="false">
                    How often should the risk register be updated?
                    <svg class="sd-faq-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                </button>
                <div class="sd-faq-a">
                    At least quarterly, or more frequently when there are significant changes in the business or external environment.
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section cta-section">
    <div class="container cta-card">
        <div>
            <span class="section-tag section-tag-light">Get Started</span>
            <h2>Want Board-Ready Risk Visibility?</h2>
            <p>Build a structured ERM framework, risk heatmaps, and periodic reporting with Corporate Synergies.</p>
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
