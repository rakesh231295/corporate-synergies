@extends('web.layouts.app')

@section('title', 'Corporate Synergies | Chartered Accountancy & Advisory')

@section('content')

{{-- ══ HERO ══ --}}
<section class="hero-section">
    <div class="hero-backdrop">
        <img src="{{ asset('img/Home-page-banner.webp') }}" alt="Corporate advisory services">
    </div>
    <div class="hero-overlay"></div>
    <div class="container hero-shell">
        <div class="hero-copy hero-copy-centered">
            <span class="section-tag">{{ $settings['hero_tag'] ?? 'Trusted Advisory Partner' }}</span>
            <h1 class="hero-title">
                <span>{{ $settings['hero_title_1'] ?? 'Empowering Businesses with Trusted' }}</span>
                <span>{{ $settings['hero_title_2'] ?? 'Advisory Solutions' }}</span>
            </h1>
            <p>{{ $settings['hero_subtitle'] ?? 'End-to-end chartered accountancy and corporate advisory services designed to help businesses grow, stay compliant, and make strategic decisions that drive long-term growth.' }}</p>
            <div class="hero-actions">
                <a href="{{ route('contact') }}" class="btn btn-primary">Get Consultation</a>
                <a href="#services" class="btn btn-secondary">Explore Services</a>
            </div>
        </div>
    </div>

    <div class="stats-bar">
        <div class="container stats-bar-inner">
            <div class="stat-item">
                <div class="stat-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </div>
                <div class="stat-content">
                    <span class="stat-number">{{ $settings['stat1_number'] ?? '15+ Years' }}</span>
                    <span class="stat-label">{{ $settings['stat1_label'] ?? 'Subject Matter Expert' }}</span>
                </div>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <div class="stat-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="10" r="3"/><path d="M12 21.7C17.3 17 20 13 20 10a8 8 0 1 0-16 0c0 3 2.7 7 8 11.7z"/></svg>
                </div>
                <div class="stat-content">
                    <span class="stat-number">{{ $settings['stat2_number'] ?? 'Multi State' }}</span>
                    <span class="stat-label">{{ $settings['stat2_label'] ?? 'Presence in India' }}</span>
                </div>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <div class="stat-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <div class="stat-content">
                    <span class="stat-number">{{ $settings['stat3_number'] ?? 'Multi Country' }}</span>
                    <span class="stat-label">{{ $settings['stat3_label'] ?? 'Exposure across Globe' }}</span>
                </div>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <div class="stat-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <div class="stat-content">
                    <span class="stat-number">{{ $settings['stat4_number'] ?? '50+ Clients' }}</span>
                    <span class="stat-label">{{ $settings['stat4_label'] ?? 'Serving Over' }}</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ══ WHO WE ARE ══ --}}
<section class="section section-light" id="about">
    <div class="container split-card">
        <div class="about-copy">
            <span class="section-tag">Who We Are</span>
            <h2>{{ $settings['about_title'] ?? 'Who We Are' }}</h2>
            <p>{{ $settings['about_content'] ?? '' }}</p>
            <a href="{{ route('about') }}" class="text-link">Learn More About Us</a>
        </div>
        <div class="about-visual">
            <img src="{{ asset('img/2-960x720.png') }}" alt="Corporate Synergies advisory professionals">
            <div class="about-visual-badge">
                <strong>{{ $settings['about_badge'] ?? 'Trusted Since 2014' }}</strong>
                <span>{{ $settings['about_badge_sub'] ?? 'Practical advisory, compliance clarity, and long-term business support.' }}</span>
            </div>
        </div>
    </div>
</section>

{{-- ══ SERVICES ══ --}}
<section class="section expertise-section" id="services">
    <div class="container">
        <div class="section-head expertise-head">
            <span class="section-tag">Our Expertise</span>
            <h2>Our Expertise</h2>
            <p>We provide a wide spectrum of advisory and compliance services to support businesses at every stage of growth.</p>
        </div>
        <div class="service-grid" id="serviceGrid">
            @php
            $staticServices = [
                ['num'=>'01','img'=>'corporate-law-and-roc-due-diligence_.png','title'=>'Corporate Law & ROC Compliance','desc'=>'Compliance and advisory support for company law, ROC filings, governance, and regulatory obligations.','route'=>'services.corporate-law'],
                ['num'=>'02','img'=>'start-up-cfo-services.png','title'=>'Startup Implementation Services','desc'=>'Structured support for startup setup, compliance readiness, financial systems, and growth planning.','route'=>'services.startup'],
                ['num'=>'03','img'=>'MerchantBanking.jpeg','title'=>'Merchant Banking','desc'=>'Advisory support for financial transactions, capital planning, documentation, and strategic execution.','route'=>'services.merchant-banking'],
                ['num'=>'04','img'=>'accounting_.png','title'=>'Accounting Services','desc'=>'Reliable accounting, reporting, and bookkeeping support for better financial clarity and control.','route'=>'services.accounting'],
                ['num'=>'05','img'=>'insurance_.png','title'=>'Insurance Advisory','desc'=>'Practical advisory support to assess insurance needs and align coverage with business risk.','route'=>'services.insurance'],
                ['num'=>'06','img'=>'audit.png','title'=>'Audit Services','desc'=>'Audit support focused on accuracy, transparency, controls, and statutory compliance requirements.','route'=>'services.audit'],
                ['num'=>'07','img'=>'Accounting-2048x1024.png','title'=>'Business Process & Internal Control','desc'=>'Process reviews and internal control frameworks to improve efficiency, reliability, and accountability.','route'=>'services.business-process'],
                ['num'=>'08','img'=>'accounting_.png','title'=>'IT & Digitalization','desc'=>'Digital transformation support for business processes, systems, reporting, and operational workflows.','route'=>'services.it'],
                ['num'=>'09','img'=>'ESG-Advisory.jpeg','title'=>'ESG Advisory','desc'=>'Guidance on environmental, social, and governance practices for responsible business growth.','route'=>'services.esg'],
                ['num'=>'10','img'=>'audit.png','title'=>'Internal Audit','desc'=>'Independent review of internal systems, controls, and risk areas to strengthen business operations.','route'=>'services.internal-audit'],
                ['num'=>'11','img'=>'about-approach.png','title'=>'Risk Management','desc'=>'Risk identification, assessment, and mitigation support to protect business value and continuity.','route'=>'services.risk'],
                ['num'=>'12','img'=>'corporate-law-and-roc-due-diligence_.png','title'=>'Corporate Governance','desc'=>'Governance advisory to strengthen board practices, compliance culture, and responsible decision-making.','route'=>'services.governance'],
                ['num'=>'13','img'=>'income-tax-services_.png','title'=>'Other Compliance Services','desc'=>'Ongoing compliance support across business, tax, regulatory, and operational requirements.','route'=>'services.other-compliance'],
                ['num'=>'14','img'=>'business-valuation_.png','title'=>'Business Valuation','desc'=>'Valuation support for investments, transactions, restructuring, reporting, and strategic decisions.','route'=>'services.valuation'],
                ['num'=>'15','img'=>'GST-services_.png','title'=>'GST Services','desc'=>'GST registration, filing, advisory, reconciliation, and compliance support for businesses.','route'=>'services.gst'],
                ['num'=>'16','img'=>'income-tax-services_.png','title'=>'Income Tax Services','desc'=>'Income tax advisory, filing, planning, representation, and compliance management services.','route'=>'services.income-tax'],
                ['num'=>'17','img'=>'income-tax-services_.png','title'=>'Personal Income Tax Services','desc'=>'Tax filing and planning support for individuals, professionals, and personal financial matters.','route'=>'services.personal-tax'],
                ['num'=>'18','img'=>'income-tax-services_.png','title'=>'Corporate Income Tax Services','desc'=>'Corporate tax compliance, planning, documentation, assessments, and advisory support.','route'=>'services.corporate-tax'],
                ['num'=>'19','img'=>'ExchangeControlServices.jpeg','title'=>'RBI / FEMA / Exchange Control Services','desc'=>'Advisory and compliance support for foreign exchange, FEMA, RBI, and cross-border regulations.','route'=>'services.rbi'],
                ['num'=>'20','img'=>'CorporateStructuring.jpeg','title'=>'M&A / Corporate Structuring','desc'=>'Transaction, merger, acquisition, and corporate structuring support for strategic growth.','route'=>'services.ma'],
            ];
            @endphp
            @foreach($staticServices as $index => $svc)
            <article class="service-card {{ $index >= 9 ? 'service-card-hidden' : '' }}" {{ $index >= 9 ? 'data-service-hidden=true' : '' }}>
                <div class="service-media">
                    <img src="{{ asset('img/'.$svc['img']) }}" alt="{{ $svc['title'] }}">
                </div>
                <div class="service-body">
                    <span class="service-index">{{ $svc['num'] }}</span>
                    <h3><a href="{{ route($svc['route']) }}" style="color:inherit">{{ $svc['title'] }}</a></h3>
                    <p>{{ $svc['desc'] }}</p>
                </div>
            </article>
            @endforeach
        </div>
        <div class="section-action">
            <button type="button" class="btn btn-primary load-more-btn" id="servicesToggle">View More</button>
        </div>
    </div>
</section>

{{-- ══ WHY US ══ --}}
<section class="section section-accent" id="why-us">
    <div class="container why-grid">
        <div class="why-copy">
            <span class="section-tag">Why Corporate Synergies</span>
            <h2>Why Corporate Synergies</h2>
            <p>Businesses choose us for a blend of technical depth, practical guidance, and a relationship-driven approach focused on measurable value.</p>
            <div class="why-intro-points">
                <div class="why-intro-item">
                    <strong>Sector-led Advisory</strong>
                    <span>Hands-on support shaped by real operating, compliance, and growth challenges.</span>
                </div>
                <div class="why-intro-item">
                    <strong>Built for Long-Term Value</strong>
                    <span>Solutions designed to improve control, clarity, and strategic decision-making.</span>
                </div>
            </div>
        </div>
        <div class="why-visual-panel">
            <div class="why-image-wrap">
                <img src="{{ asset('img/team-group.png') }}" alt="Corporate Synergies professional advisory team">
            </div>
            <div class="why-list">
                <div class="feature-item">Experienced team of CA, CS &amp; CMA professionals</div>
                <div class="feature-item">Strong industry exposure across multiple sectors</div>
                <div class="feature-item">Presence and collaborations across multiple states</div>
                <div class="feature-item">Tailored solutions aligned with business needs</div>
                <div class="feature-item">Focus on long-term value creation</div>
            </div>
        </div>
    </div>
</section>

{{-- ══ INDUSTRIES ══ --}}
<section class="section clientele-section" id="clientele">
    <div class="container">
        <div class="clientele-header">
            <span class="section-tag section-tag-light">Trusted by Leading Businesses</span>
            <h2>Industries We Serve</h2>
            <p>Our client base spans across diverse industries, reflecting our ability to deliver specialized advisory and compliance solutions for every sector.</p>
        </div>
        <div class="industry-grid">
            @php
            $industries = [
                ['icon'=>'<path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/>', 'name'=>'Manufacturing', 'sub'=>'Iron & Steel, Cement, Industrial'],
                ['icon'=>'<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>', 'name'=>'FMCG & Retail', 'sub'=>'Consumer Goods, E-Commerce'],
                ['icon'=>'<rect x="1" y="6" width="22" height="12" rx="2"/><path d="M1 10h22"/>', 'name'=>'Financial Services', 'sub'=>'Banking, Insurance, NBFCs'],
                ['icon'=>'<circle cx="12" cy="12" r="3"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/>', 'name'=>'Energy & Gas', 'sub'=>'Power, Renewable, Petroleum'],
                ['icon'=>'<rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/>', 'name'=>'IT', 'sub'=>'SaaS, Software, Digital'],
                ['icon'=>'<path d="M22 12h-4l-3 9L9 3l-3 9H2"/>', 'name'=>'Infrastructure', 'sub'=>'Construction, Real Estate'],
                ['icon'=>'<path d="M12 20V10"/><path d="M18 20V4"/><path d="M6 20v-4"/>', 'name'=>'Startups', 'sub'=>'Early Stage, Growth, Funded'],
                ['icon'=>'<circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>', 'name'=>'Iron & Steel', 'sub'=>'Import, Export, FEMA'],
            ];
            @endphp
            @foreach($industries as $ind)
            <div class="industry-card">
                <div class="industry-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">{!! $ind['icon'] !!}</svg>
                </div>
                <h4>{{ $ind['name'] }}</h4>
                <span>{{ $ind['sub'] }}</span>
            </div>
            @endforeach
        </div>
        <div class="clientele-footer">
            <a href="{{ route('contact') }}" class="btn btn-gold-outline">Partner With Us</a>
        </div>
    </div>
</section>

{{-- ══ CLIENTELE CTA ══ --}}
<section class="section section-light" id="clientele-preview">
    <div class="container cta-card">
        <div>
            <span class="section-tag">Clientele Preview</span>
            <h2>Trusted by Leading Businesses</h2>
            <p>Our client base spans across industries including manufacturing, FMCG, infrastructure, energy, startups, and financial services.</p>
        </div>
        <a href="{{ route('clientele') }}" class="btn btn-primary">View All Clients</a>
    </div>
</section>

{{-- ══ INSIGHTS ══ --}}
<section class="section insights-section" id="insights">
    <div class="container">
        <div class="insights-header">
            <span class="section-tag">Insights &amp; Updates</span>
            <h2>Latest Insights</h2>
            <p>Stay informed with the latest updates on taxation, corporate regulations, and financial strategies.</p>
        </div>

        @if($latestBlogs->count())
        <div class="insights-featured">
            @php $featured = $latestBlogs->first(); @endphp
            <article class="insight-feature">
                <div class="insight-feature-media">
                    <img src="{{ $featured->image ? asset('storage/'.$featured->image) : asset('img/income-tax-services_.png') }}" alt="{{ $featured->title }}">
                    <div class="insight-feature-overlay"></div>
                </div>
                <div class="insight-feature-content">
                    <span class="insight-tag">{{ $featured->category }}</span>
                    <h3>{{ $featured->title }}</h3>
                    <p>{{ $featured->excerpt ?: Str::limit(strip_tags($featured->content), 160) }}</p>
                    <a href="{{ route('blog.show', $featured->slug) }}" class="insight-read-more">Read More <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></a>
                </div>
            </article>
            <div class="insight-stack">
                @foreach($latestBlogs->skip(1) as $post)
                <article class="insight-compact">
                    <div class="insight-compact-media">
                        <img src="{{ $post->image ? asset('storage/'.$post->image) : asset('img/corporate-law-and-roc-due-diligence_.png') }}" alt="{{ $post->title }}">
                    </div>
                    <div class="insight-compact-body">
                        <span class="insight-tag">{{ $post->category }}</span>
                        <h3>{{ $post->title }}</h3>
                        <p>{{ $post->excerpt ?: Str::limit(strip_tags($post->content), 100) }}</p>
                        <a href="{{ route('blog.show', $post->slug) }}" class="insight-read-more">Read More <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></a>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
        @else
        <div class="insights-featured">
            <article class="insight-feature">
                <div class="insight-feature-media"><img src="{{ asset('img/income-tax-services_.png') }}" alt="Insights"><div class="insight-feature-overlay"></div></div>
                <div class="insight-feature-content">
                    <span class="insight-tag">Taxation</span>
                    <h3>Taxation Updates</h3>
                    <p>Key changes in direct and indirect taxation that businesses should monitor proactively.</p>
                    <a href="{{ route('blog') }}" class="insight-read-more">Read More <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></a>
                </div>
            </article>
        </div>
        @endif
    </div>
</section>

{{-- ══ CTA ══ --}}
<section class="section cta-section" id="contact">
    <div class="container cta-card">
        <div>
            <span class="section-tag section-tag-light">Let's Work Together</span>
            <h2>Let's Work Together</h2>
            <p>Partner with us to simplify compliance, strengthen financial systems, and drive sustainable growth.</p>
        </div>
        <a href="mailto:{{ $settings['email'] ?? 'info@corporatesynergies.in' }}" class="btn btn-light">Book a Consultation</a>
    </div>
</section>

@endsection
