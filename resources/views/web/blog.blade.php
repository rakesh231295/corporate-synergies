@extends('web.layouts.app')
@section('title', 'Blogs & Insights | Corporate Synergies')

@section('content')

<section class="about-hero">
    <div class="about-hero-backdrop">
        <img src="{{ asset('img/Home-page-banner.webp') }}" alt="Corporate Synergies insights">
    </div>
    <div class="about-hero-overlay"></div>
    <div class="container about-hero-content">
        <span class="section-tag section-tag-light">Blog</span>
        <h1>Insights</h1>
        <p>Explore practical updates, perspectives, and guidance across taxation, compliance, corporate advisory, and business strategy.</p>
        <div class="about-hero-breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            <span>Insights</span>
        </div>
    </div>
</section>

{{-- Featured + Latest --}}
<section class="section insights-section" id="latest-articles">
    <div class="container">
        <div class="insights-header">
            <span class="section-tag">Latest Articles</span>
            <h2>Latest Articles</h2>
            <p>Stay informed with curated articles and updates designed to help businesses make confident decisions.</p>
        </div>

        @if($allBlogs->count())
        @php
            $feat   = $featured ?? $allBlogs->first();
            $others = $allBlogs->where('id', '!=', $feat->id)->take(2)->values();
        @endphp
        <div class="insights-featured">
            <article class="insight-feature">
                <div class="insight-feature-media">
                    <img src="{{ $feat->image ? asset('storage/'.$feat->image) : asset('img/income-tax-services_.png') }}" alt="{{ $feat->title }}">
                    <div class="insight-feature-overlay"></div>
                </div>
                <div class="insight-feature-content">
                    <span class="insight-tag">{{ $feat->blogCategory?->name ?? $feat->category }}</span>
                    <h3>{{ $feat->title }}</h3>
                    <p>{{ $feat->excerpt ?: Str::limit(strip_tags($feat->content), 180) }}</p>
                    <a href="{{ route('blog.show', $feat->slug) }}" class="insight-read-more">Read More <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></a>
                </div>
            </article>
            @if($others->count())
            <div class="insight-stack">
                @foreach($others as $post)
                <article class="insight-compact">
                    <div class="insight-compact-media">
                        <img src="{{ $post->image ? asset('storage/'.$post->image) : asset('img/corporate-law-and-roc-due-diligence_.png') }}" alt="{{ $post->title }}">
                    </div>
                    <div class="insight-compact-body">
                        <span class="insight-tag">{{ $post->blogCategory?->name ?? $post->category }}</span>
                        <h3>{{ $post->title }}</h3>
                        <p>{{ $post->excerpt ?: Str::limit(strip_tags($post->content), 100) }}</p>
                        <a href="{{ route('blog.show', $post->slug) }}" class="insight-read-more">Read More <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></a>
                    </div>
                </article>
                @endforeach
            </div>
            @endif
        </div>
        @else
        <div class="insights-featured">
            <article class="insight-feature">
                <div class="insight-feature-media"><img src="{{ asset('img/income-tax-services_.png') }}" alt="Insights"><div class="insight-feature-overlay"></div></div>
                <div class="insight-feature-content">
                    <span class="insight-tag">Taxation</span>
                    <h3>Taxation Updates</h3>
                    <p>Key changes in direct and indirect taxation that businesses should monitor proactively.</p>
                </div>
            </article>
        </div>
        @endif
    </div>
</section>

{{-- Dynamic Category Sections --}}
@foreach($blogsByCategory as $catId => $data)
@if($data['blogs']->count())
@php $isEven = $loop->even; @endphp
<section class="section {{ $isEven ? 'section-light' : '' }}" id="category-{{ $data['category']->slug }}">
    <div class="container">
        <div class="team-section-header" style="margin-bottom:48px;">
            <span class="section-tag">{{ $data['category']->name }}</span>
            <h2>{{ $data['category']->name }}</h2>
            @if($data['category']->description)
            <p>{{ $data['category']->description }}</p>
            @endif
        </div>

        @php
            $catFeat   = $data['blogs']->first();
            $catOthers = $data['blogs']->skip(1)->take(2)->values();
        @endphp

        <div class="insights-featured">
            <article class="insight-feature">
                <div class="insight-feature-media">
                    <img src="{{ $catFeat->image ? asset('storage/'.$catFeat->image) : asset('img/income-tax-services_.png') }}" alt="{{ $catFeat->title }}">
                    <div class="insight-feature-overlay"></div>
                </div>
                <div class="insight-feature-content">
                    <span class="insight-tag">{{ $data['category']->name }}</span>
                    <h3>{{ $catFeat->title }}</h3>
                    <p>{{ $catFeat->excerpt ?: Str::limit(strip_tags($catFeat->content), 160) }}</p>
                    <a href="{{ route('blog.show', $catFeat->slug) }}" class="insight-read-more">Read More <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></a>
                </div>
            </article>
            @if($catOthers->count())
            <div class="insight-stack">
                @foreach($catOthers as $p)
                <article class="insight-compact">
                    <div class="insight-compact-media">
                        <img src="{{ $p->image ? asset('storage/'.$p->image) : asset('img/corporate-law-and-roc-due-diligence_.png') }}" alt="{{ $p->title }}">
                    </div>
                    <div class="insight-compact-body">
                        <span class="insight-tag">{{ $data['category']->name }}</span>
                        <h3>{{ $p->title }}</h3>
                        <p>{{ $p->excerpt ?: Str::limit(strip_tags($p->content), 100) }}</p>
                        <a href="{{ route('blog.show', $p->slug) }}" class="insight-read-more">Read More <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></a>
                    </div>
                </article>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</section>
@endif
@endforeach

<section class="section cta-section">
    <div class="container cta-card">
        <div>
            <span class="section-tag section-tag-light">Stay Informed</span>
            <h2>Need Expert Guidance?</h2>
            <p>Connect with us for advisory and compliance support backed by practical insight and technical expertise.</p>
        </div>
        <a href="{{ route('contact') }}" class="btn btn-light">Book a Consultation</a>
    </div>
</section>

@endsection
