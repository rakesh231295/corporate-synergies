@extends('web.layouts.app')
@section('title', $service->title . ' | Corporate Synergies')
@section('meta_description', $service->short_description)

@section('content')

{{-- ══ HERO ══ --}}
<section class="about-hero">
    <div class="about-hero-backdrop">
        <img src="{{ Str::startsWith($service->hero_image ?: $service->image, 'img/') ? asset($service->hero_image ?: $service->image) : asset('storage/'.($service->hero_image ?: $service->image)) }}" alt="{{ $service->title }}">
    </div>
    <div class="about-hero-overlay"></div>
    <div class="container about-hero-content">
        <span class="section-tag section-tag-light">Our Services</span>
        <h1>{{ $service->title }}</h1>
        <p>{{ $service->short_description }}</p>
        <div class="about-hero-breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            <a href="{{ route('services') }}">Services</a>
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            <span>{{ $service->title }}</span>
        </div>
    </div>
</section>

{{-- ══ STATS BAR ══ --}}
@if($service->stat1_num)
<div class="cl-hero-stats">
    <div class="container">
        <div class="cl-hero-stats-inner">
            @foreach([1,2,3,4] as $n)
                @if($service->{"stat{$n}_num"})
                <div class="cl-stat">
                    <span class="cl-stat-num">{{ $service->{"stat{$n}_num"} }}</span>
                    <span class="cl-stat-label">{{ $service->{"stat{$n}_label"} }}</span>
                </div>
                @endif
            @endforeach
        </div>
    </div>
</div>
@endif

{{-- ══ LAYER 1: OVERVIEW / DESCRIPTION ══ --}}
@if($service->description)
<section class="section section-light">
    <div class="container">
        <div class="cl-overview">
            <div class="cl-overview-copy">
                <span class="section-tag">Overview</span>
                <h2>{{ $service->title }}</h2>
                <div class="service-rich-content">{!! $service->description !!}</div>
                <a href="{{ route('contact') }}" class="btn btn-primary" style="margin-top:24px;display:inline-flex">Book a Consultation</a>
            </div>
            <div class="cl-overview-img">
                <img src="{{ Str::startsWith($service->image, 'img/') ? asset($service->image) : asset('storage/'.$service->image) }}" alt="{{ $service->title }}">
                <div class="cl-overview-img-badge">
                    <div class="cl-overview-img-badge-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
                    </div>
                    <div>
                        <strong>Expert Advisory</strong>
                        <span>Standards-aligned service</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

{{-- ══ LAYER 2: SERVICES INCLUDE ══ --}}
@if($service->services_include)
<section class="section">
    <div class="container">
        <div class="team-section-header" style="margin-bottom:52px;">
            <span class="section-tag">What We Cover</span>
            <h2>Services Include</h2>
            <p>Detailed coverage across all major areas within this service category.</p>
        </div>
        <div class="service-rich-content">{!! $service->services_include !!}</div>
    </div>
</section>
@endif

{{-- ══ LAYER 3a: KEY BENEFITS ══ --}}
@if($service->benefits)
<section class="section section-light">
    <div class="container">
        <div class="team-section-header" style="margin-bottom:52px;">
            <span class="section-tag">Why It Matters</span>
            <h2>Key Benefits</h2>
            <p>Reliable outcomes, better controls, and a smooth service experience.</p>
        </div>
        <div class="service-rich-content">{!! $service->benefits !!}</div>
    </div>
</section>
@endif

{{-- ══ LAYER 3b: WHO CAN BENEFIT ══ --}}
@if($service->who_can_benefit)
<section class="section section-accent-navy">
    <div class="container">
        <div class="cl-who-layout">
            <div class="cl-who-copy">
                <span class="section-tag section-tag-light">Ideal For</span>
                <h2>Who Can Benefit</h2>
                <p>Tailored support for businesses, individuals, and organizations with specific advisory and compliance needs.</p>
            </div>
            <div class="service-rich-content">{!! $service->who_can_benefit !!}</div>
        </div>
    </div>
</section>
@endif

{{-- ══ LAYER 3c: WHY CHOOSE US ══ --}}
@if($service->why_choose_us)
<section class="section">
    <div class="container">
        <div class="cl-why-layout">
            <div class="cl-why-copy">
                <span class="section-tag">Our Edge</span>
                <h2>Why Choose Corporate Synergies</h2>
                <p>A quality-focused, standards-aligned approach with sector experience and integrated delivery.</p>
                <a href="{{ route('contact') }}" class="btn btn-primary" style="margin-top:24px;display:inline-flex">Schedule a Free Call</a>
            </div>
            <div class="service-rich-content">{!! $service->why_choose_us !!}</div>
        </div>
    </div>
</section>
@endif

{{-- ══ FAQ ══ --}}
@if(!empty($faqs))
<section class="section">
    <div class="container" style="max-width:860px;">
        <div class="team-section-header" style="margin-bottom:48px;">
            <span class="section-tag">FAQs</span>
            <h2>Frequently Asked Questions</h2>
            <p>Quick answers to common questions about this service.</p>
        </div>
        <div class="sd-faq-list">
            @foreach($faqs as $faq)
            <div class="sd-faq-item">
                <button class="sd-faq-q" aria-expanded="false">
                    {{ $faq['q'] }}
                    <svg class="sd-faq-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                </button>
                <div class="sd-faq-a">{{ $faq['a'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ══ RELATED SERVICES ══ --}}
@if($relatedServices->count())
<section class="section expertise-section">
    <div class="container">
        <div class="section-head expertise-head">
            <span class="section-tag">Related Services</span>
            <h2>You May Also Need</h2>
            <p>Explore other advisory services that complement your requirements.</p>
        </div>
        <div class="service-grid">
            @foreach($relatedServices as $i => $rel)
            <article class="service-card">
                <div class="service-media">
                    <img src="{{ Str::startsWith($rel->image, 'img/') ? asset($rel->image) : asset('storage/'.$rel->image) }}" alt="{{ $rel->title }}">
                </div>
                <div class="service-body">
                    <span class="service-index">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3><a href="{{ route('service.show', $rel->slug) }}" style="color:inherit">{{ $rel->title }}</a></h3>
                    <p>{{ $rel->short_description }}</p>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ══ CTA ══ --}}
<section class="section cta-section">
    <div class="container cta-card">
        <div>
            <span class="section-tag section-tag-light">Get Started</span>
            <h2>Need {{ $service->title }} Support?</h2>
            <p>Get a smooth, standards-aligned service experience with actionable insights from Corporate Synergies.</p>
        </div>
        <a href="{{ route('contact') }}" class="btn btn-light">Schedule a Consultation</a>
    </div>
</section>

@endsection

@push('scripts')
<script>
document.querySelectorAll('.sd-faq-q').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var expanded = this.getAttribute('aria-expanded') === 'true';
        document.querySelectorAll('.sd-faq-q').forEach(function(b) {
            b.setAttribute('aria-expanded', 'false');
            b.nextElementSibling.classList.remove('open');
        });
        if (!expanded) {
            this.setAttribute('aria-expanded', 'true');
            this.nextElementSibling.classList.add('open');
        }
    });
});
</script>
@endpush
