@extends('web.layouts.app')
@section('title', 'It Digitalization | Corporate Synergies')

@section('content')

<section class="about-hero">
    <div class="about-hero-backdrop">
        <img src="{{ asset('img/about-growth.png') }}" alt="IT and Digitalization">
    </div>
    <div class="about-hero-overlay"></div>
    <div class="container about-hero-content">
        <span class="section-tag section-tag-light">Our Services</span>
        <h1>IT &amp; Digitalization</h1>
        <p>Business-first IT advisory to automate workflows, improve data quality, strengthen cybersecurity, and drive measurable digital transformation.</p>
        <div class="about-hero-breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            <a href="{{ route('services') }}">Services</a>
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            <span>IT &amp; Digitalization</span>
        </div>
    </div>
</section>

<div class="cl-hero-stats">
    <div class="container">
        <div class="cl-hero-stats-inner">
            <div class="cl-stat">
                <span class="cl-stat-num">Vendor</span>
                <span class="cl-stat-label">Neutral Advice</span>
            </div>
            <div class="cl-stat">
                <span class="cl-stat-num">ITGC</span>
                <span class="cl-stat-label">Controls &amp; Remediation</span>
            </div>
            <div class="cl-stat">
                <span class="cl-stat-num">BI</span>
                <span class="cl-stat-label">Dashboards</span>
            </div>
            <div class="cl-stat">
                <span class="cl-stat-num">Automation</span>
                <span class="cl-stat-label">ROI Focus</span>
            </div>
        </div>
    </div>
</div>

<section class="section section-light">
    <div class="container">
        <div class="cl-overview">
            <div class="cl-overview-copy">
                <span class="section-tag">Overview</span>
                <h2>Digital Transformation with a Business Lens</h2>
                <p>Technology is no longer optional — it is a competitive necessity. Corporate Synergies helps businesses leverage IT to automate processes, improve data quality, strengthen cybersecurity, and drive digital transformation.</p>
                <p>Our advisory is business-first: we don’t sell software, we help you select, implement, and optimise the right technology for your specific needs.</p>
                <ul class="cl-checklist">
                    <li>Vendor-neutral advice — we recommend what’s right, not what pays us commission</li>
                    <li>Business process lens: technology aligned to your operational workflows</li>
                    <li>Reduced IT risk through robust ITGC and cybersecurity controls</li>
                    <li>Measurable ROI from automation and digitalization initiatives</li>
                </ul>
                <a href="{{ route('contact') }}" class="btn btn-primary">Book a Consultation</a>
            </div>
            <div class="cl-overview-img">
                <img src="{{ asset('img/about-growth.png') }}" alt="IT and Digitalization Services">
                <div class="cl-overview-img-badge">
                    <div class="cl-overview-img-badge-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    </div>
                    <div>
                        <strong>Unbiased Advisory</strong>
                        <span>Select + implement</span>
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
            <p>Controls, audit readiness, analytics, and automation — implemented with strong governance.</p>
        </div>
        <div class="cl-services-grid">
            <div class="cl-service-card">
                <span class="cl-service-num">01</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg></div>
                <h4>ITGC Assessment &amp; Remediation</h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">02</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="20" x2="12" y2="10"/><line x1="18" y1="20" x2="18" y2="4"/><line x1="6" y1="20" x2="6" y2="16"/></svg></div>
                <h4>Data Analytics &amp; BI Dashboards</h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">03</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg></div>
                <h4>Workflow Automation<br><small style="font-weight:400;color:var(--text-light)">Approvals, e-invoicing, e-way bills</small></h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">04</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div>
                <h4>IT Audit &amp; SOC Readiness</h4>
            </div>
            <div class="cl-service-card">
                <span class="cl-service-num">05</span>
                <div class="cl-service-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3h18v18H3z"/><path d="M8 7h8"/><path d="M8 11h8"/><path d="M8 15h5"/></svg></div>
                <h4>RPA Feasibility &amp; Implementation<br><small style="font-weight:400;color:var(--text-light)">Robotic Process Automation</small></h4>
            </div>
        </div>
    </div>
</section>

<section class="section section-light">
    <div class="container">
        <div class="team-section-header" style="margin-bottom:52px;">
            <span class="section-tag">Why It Matters</span>
            <h2>Key Benefits</h2>
            <p>Unbiased advice, better controls, and automation outcomes you can measure.</p>
        </div>
        <div class="cl-benefits-strip">
            <div class="cl-benefit">
                <div class="cl-benefit-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
                </div>
                <h4>Vendor-Neutral Advice</h4>
                <p>We recommend what’s right for your business, not what we sell.</p>
            </div>
            <div class="cl-benefit">
                <div class="cl-benefit-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                </div>
                <h4>Aligned to Operations</h4>
                <p>Technology aligned to your processes and internal control requirements.</p>
            </div>
            <div class="cl-benefit">
                <div class="cl-benefit-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                </div>
                <h4>Reduced IT Risk</h4>
                <p>Robust ITGCs and cybersecurity controls to reduce IT risk exposure.</p>
            </div>
            <div class="cl-benefit">
                <div class="cl-benefit-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 3v18h18"/><path d="M7 14l4-4 4 4 5-6"/></svg>
                </div>
                <h4>Measurable ROI</h4>
                <p>Automation and digital initiatives with clear metrics and outcomes.</p>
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
                <p>Digital control environment strengthening and automation support for finance, HR, and operations.</p>
            </div>
            <div class="cl-who-cards" style="display:flex;flex-direction:column;gap:20px;">
                <div class="cl-who-card" style="width:100%;">
                    <div class="cl-who-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l8 4v6c0 5-3.5 9.5-8 10-4.5-.5-8-5-8-10V6l8-4z"/></svg>
                    </div>
                    <h4>Strengthening Control Environment</h4>
                    <p>Companies looking to strengthen digitalised control environment for identified risk areas.</p>
                </div>
                <div class="cl-who-card" style="width:100%;">
                    <div class="cl-who-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                    </div>
                    <h4>Automation Initiatives</h4>
                    <p>Businesses seeking to automate manual processes across finance, HR, and operations.</p>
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
                <p>Business + technology expertise with unbiased advisory and integrated delivery with audit, process, and risk practices.</p>
                <a href="{{ route('contact') }}" class="btn btn-primary">Schedule a Free Call</a>
            </div>
            <div class="cl-why-list">
                <div class="cl-why-row">
                    <span class="cl-why-row-num">01</span>
                    <div>
                        <h4>Business + Technology Team</h4>
                        <p>CAs and IT professionals under one roof for practical, business-aligned outcomes.</p>
                    </div>
                </div>
                <div class="cl-why-row">
                    <span class="cl-why-row-num">02</span>
                    <div>
                        <h4>Cross-Industry Experience</h4>
                        <p>Cross-industry implementation experience across processes and digital controls.</p>
                    </div>
                </div>
                <div class="cl-why-row">
                    <span class="cl-why-row-num">03</span>
                    <div>
                        <h4>Unbiased Advisory</h4>
                        <p>We don’t sell software licences — our advice is unbiased.</p>
                    </div>
                </div>
                <div class="cl-why-row">
                    <span class="cl-why-row-num">04</span>
                    <div>
                        <h4>Integrated Practices</h4>
                        <p>Integrated with our audit, process, and risk management practices.</p>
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
            <p>Quick answers to common questions about IT controls and digital implementation.</p>
        </div>
        <div class="sd-faq-list">
            <div class="sd-faq-item">
                <button class="sd-faq-q" aria-expanded="false">
                    Do you implement Digital applications directly?
                    <svg class="sd-faq-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                </button>
                <div class="sd-faq-a">
                    Yes, We provide customised digitalised application based on the risks identified and aligned control environment to mitigate the business risk. We design the process, UAT support, and post-go-live optimisation.
                </div>
            </div>
            <div class="sd-faq-item">
                <button class="sd-faq-q" aria-expanded="false">
                    What are IT General Controls (ITGC)?
                    <svg class="sd-faq-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                </button>
                <div class="sd-faq-a">
                    ITGCs are controls over IT infrastructure: access management, change management, backup and recovery, and IT operations. They are a mandatory audit area for listed companies and SOC engagements.
                </div>
            </div>
            <div class="sd-faq-item">
                <button class="sd-faq-q" aria-expanded="false">
                    Can you help with automatic invoicing posting &amp; three-way match?
                    <svg class="sd-faq-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                </button>
                <div class="sd-faq-a">
                    Yes. We can design and configure automatically invoice posting in system and configuring automated 3 way match.
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section cta-section">
    <div class="container cta-card">
        <div>
            <span class="section-tag section-tag-light">Get Started</span>
            <h2>Ready to Automate and Strengthen Controls?</h2>
            <p>Drive measurable ROI with workflow automation, IT controls, and unbiased technology advisory from Corporate Synergies.</p>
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
