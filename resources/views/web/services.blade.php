@extends('web.layouts.app')
@section('title', 'Our Services | Corporate Synergies')

@section('content')

<section class="about-hero">
    <div class="about-hero-backdrop">
        <img src="{{ asset('img/Home-page-banner.webp') }}" alt="Corporate Synergies services">
    </div>
    <div class="about-hero-overlay"></div>
    <div class="container about-hero-content">
        <span class="section-tag section-tag-light">Services</span>
        <h1>Our Services</h1>
        <p>We offer a comprehensive range of advisory and compliance services designed to support businesses in managing risk, ensuring compliance, and achieving sustainable growth.</p>
        <div class="about-hero-breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            <span>Services</span>
        </div>
    </div>
</section>

<section class="section expertise-section" id="services-list">
    <div class="container">
        <div class="section-head expertise-head">
            <span class="section-tag section-tag-light">What We Offer</span>
            <h2>Services List</h2>
            <p>Explore our complete portfolio of advisory, compliance, tax, audit, governance, and business support services.</p>
        </div>
        <div class="service-grid">
            @php
            $services = [
                ['num'=>'01','img'=>'corporate-law-and-roc-due-diligence_.png','title'=>'Corporate Law &amp; ROC Compliance','desc'=>'Compliance and advisory support for company law, ROC filings, governance, and regulatory obligations.','route'=>'services.corporate-law'],
                ['num'=>'02','img'=>'start-up-cfo-services.png','title'=>'Startup Implementation Services','desc'=>'Structured support for startup setup, compliance readiness, financial systems, and growth planning.','route'=>'services.startup'],
                ['num'=>'03','img'=>'MerchantBanking.jpeg','title'=>'Merchant Banking','desc'=>'Advisory support for financial transactions, capital planning, documentation, and strategic execution.','route'=>'services.merchant-banking'],
                ['num'=>'04','img'=>'accounting_.png','title'=>'Accounting Services','desc'=>'Reliable accounting, reporting, and bookkeeping support for better financial clarity and control.','route'=>'services.accounting'],
                ['num'=>'05','img'=>'insurance_.png','title'=>'Insurance Advisory','desc'=>'Practical advisory support to assess insurance needs and align coverage with business risk.','route'=>'services.insurance'],
                ['num'=>'06','img'=>'audit.png','title'=>'Audit Services','desc'=>'Audit support focused on accuracy, transparency, controls, and statutory compliance requirements.','route'=>'services.audit'],
                ['num'=>'07','img'=>'Accounting-2048x1024.png','title'=>'Business Process &amp; Internal Control','desc'=>'Process reviews and internal control frameworks to improve efficiency, reliability, and accountability.','route'=>'services.business-process'],
                ['num'=>'08','img'=>'accounting_.png','title'=>'IT &amp; Digitalization','desc'=>'Digital transformation support for business processes, systems, reporting, and operational workflows.','route'=>'services.it'],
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
                ['num'=>'20','img'=>'CorporateStructuring.jpeg','title'=>'M&amp;A / Corporate Structuring','desc'=>'Transaction, merger, acquisition, and corporate structuring support for strategic growth.','route'=>'services.ma'],
            ];
            @endphp
            @foreach($services as $svc)
            <article class="service-card">
                <div class="service-media">
                    <img src="{{ asset('img/'.$svc['img']) }}" alt="{{ strip_tags($svc['title']) }}">
                </div>
                <div class="service-body">
                    <span class="service-index">{{ $svc['num'] }}</span>
                    <h3><a href="{{ route($svc['route']) }}" style="color:inherit">{!! $svc['title'] !!}</a></h3>
                    <p>{{ $svc['desc'] }}</p>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>

<section class="section cta-section" id="contact">
    <div class="container cta-card">
        <div>
            <span class="section-tag section-tag-light">Need Advisory Support?</span>
            <h2>Let's Discuss Your Requirements</h2>
            <p>Connect with us for practical advisory and compliance support tailored to your business goals.</p>
        </div>
        <a href="{{ route('contact') }}" class="btn btn-light">Book a Consultation</a>
    </div>
</section>

@endsection
