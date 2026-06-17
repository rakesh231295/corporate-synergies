@extends('web.layouts.app')
@section('title', $post->title . ' | Corporate Synergies Blog')
@section('meta_description', $post->excerpt ?: Str::limit(strip_tags($post->content), 160))

@section('content')

<section class="about-hero">
    <div class="about-hero-backdrop">
        <img src="{{ $post->image ? asset('storage/'.$post->image) : asset('img/Home-page-banner.webp') }}" alt="{{ $post->title }}">
    </div>
    <div class="about-hero-overlay"></div>
    <div class="container about-hero-content">
        <span class="section-tag section-tag-light">{{ $post->blogCategory?->name ?? $post->category }}</span>
        <h1>{{ $post->title }}</h1>
        <p>{{ $post->published_at?->format('d M Y') }} @if($post->tag) &nbsp;·&nbsp; {{ $post->tag }} @endif</p>
        <div class="about-hero-breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            <a href="{{ route('blog') }}">Insights</a>
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            <span>{{ Str::limit($post->title, 40) }}</span>
        </div>
    </div>
</section>

<section class="section section-light">
    <div class="container" style="max-width:900px;">
        <div class="blog-detail-card" style="background:white;border-radius:24px;padding:48px;border:1px solid var(--border);box-shadow:var(--shadow-md);">
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:28px;flex-wrap:wrap;">
                <span class="insight-tag">{{ $post->blogCategory?->name ?? $post->category }}</span>
                @if($post->tag)
                <span class="insight-tag" style="background:rgba(12,30,54,0.06);color:var(--text-light);border-color:var(--border)">{{ $post->tag }}</span>
                @endif
                <span style="color:var(--text-light);font-size:0.82rem;margin-left:auto">{{ $post->published_at?->format('d F Y') }}</span>
            </div>

            @if($post->image)
            <div style="margin-bottom:32px;border-radius:16px;overflow:hidden;max-height:480px;">
                <img src="{{ asset('storage/'.$post->image) }}" alt="{{ $post->title }}" style="width:100%;height:100%;object-fit:cover;">
            </div>
            @endif

            <div class="blog-rich-content" style="line-height:1.85;font-size:1rem;color:var(--text);">
                {!! $post->content !!}
            </div>

            <div style="margin-top:36px;padding-top:24px;border-top:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
                <a href="{{ route('blog') }}" style="display:inline-flex;align-items:center;gap:8px;color:var(--gold);font-weight:600;font-size:0.9rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                    Back to Insights
                </a>
                <a href="{{ route('contact') }}" class="btn btn-primary" style="min-height:44px;padding:0 24px;font-size:0.88rem">Get Advisory Support</a>
            </div>
        </div>
    </div>
</section>

@if($related->count())
<section class="section insights-section">
    <div class="container">
        <div class="insights-header">
            <span class="section-tag">Related Articles</span>
            <h2>More from {{ $post->blogCategory?->name ?? $post->category }}</h2>
        </div>
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:24px;">
            @foreach($related as $rel)
            <article class="insight-compact" style="flex-direction:column;">
                <div class="insight-compact-media" style="width:100%;height:200px;">
                    <img src="{{ $rel->image ? asset('storage/'.$rel->image) : asset('img/income-tax-services_.png') }}" alt="{{ $rel->title }}" style="width:100%;height:100%;object-fit:cover;">
                </div>
                <div class="insight-compact-body">
                    <span class="insight-tag">{{ $rel->blogCategory?->name ?? $rel->category }}</span>
                    <h3>{{ $rel->title }}</h3>
                    <p>{{ $rel->excerpt ?: Str::limit(strip_tags($rel->content), 100) }}</p>
                    <a href="{{ route('blog.show', $rel->slug) }}" class="insight-read-more">Read More <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></a>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="section cta-section">
    <div class="container cta-card">
        <div>
            <span class="section-tag section-tag-light">Expert Advisory</span>
            <h2>Have Questions? Let's Talk.</h2>
            <p>Our team is ready to provide clarity on compliance, taxation, and strategic business decisions.</p>
        </div>
        <a href="{{ route('contact') }}" class="btn btn-light">Book a Consultation</a>
    </div>
</section>

@endsection
