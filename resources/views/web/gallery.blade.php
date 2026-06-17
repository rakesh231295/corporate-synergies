@extends('web.layouts.app')
@section('title', 'Gallery | Corporate Synergies')

@section('content')

<section class="about-hero">
    <div class="about-hero-backdrop">
        <img src="{{ asset('img/team-group.png') }}" alt="Corporate Synergies gallery and media">
    </div>
    <div class="about-hero-overlay"></div>
    <div class="container about-hero-content">
        <span class="section-tag section-tag-light">Gallery &amp; Media</span>
        <h1>Gallery &amp; Media</h1>
        <p>Explore moments from our team, office, events, client interactions, and professional achievements.</p>
        <div class="about-hero-breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            <span>Gallery</span>
        </div>
    </div>
</section>

<section class="section section-light gallery-page-section">
    <div class="container">
        <div class="team-section-header">
            <span class="section-tag">Media Preview</span>
            <h2>Team &amp; Office</h2>
            <p>A glimpse of our people, workplace, and collaborative environment.</p>
        </div>
        <div class="gallery-grid">
            <button class="gallery-card" type="button" data-gallery-src="{{ asset('img/team-group.png') }}" data-gallery-title="Team & Office"><img src="{{ asset('img/team-group.png') }}" alt="Team and office"></button>
            <button class="gallery-card" type="button" data-gallery-src="{{ asset('img/1-960x720.png') }}" data-gallery-title="Team & Office"><img src="{{ asset('img/1-960x720.png') }}" alt="Office discussion"></button>
            <button class="gallery-card" type="button" data-gallery-src="{{ asset('img/2-960x720.png') }}" data-gallery-title="Team & Office"><img src="{{ asset('img/2-960x720.png') }}" alt="Corporate team"></button>
        </div>
    </div>
</section>

<section class="section gallery-page-section">
    <div class="container">
        <div class="team-section-header">
            <span class="section-tag">Events</span>
            <h2>Events &amp; Engagements</h2>
            <p>Selected moments from professional events, meetings, and engagement activities.</p>
        </div>
        <div class="gallery-grid">
            <button class="gallery-card" type="button" data-gallery-src="{{ asset('img/WhatsApp-Image-2023-10-11-at-15.02.47-1096x1536.jpeg') }}" data-gallery-title="Events & Engagements"><img src="{{ asset('img/WhatsApp-Image-2023-10-11-at-15.02.47-1096x1536.jpeg') }}" alt="Event engagement"></button>
            <button class="gallery-card" type="button" data-gallery-src="{{ asset('img/about-approach.png') }}" data-gallery-title="Events & Engagements"><img src="{{ asset('img/about-approach.png') }}" alt="Professional engagement"></button>
            <button class="gallery-card" type="button" data-gallery-src="{{ asset('img/about-growth.png') }}" data-gallery-title="Events & Engagements"><img src="{{ asset('img/about-growth.png') }}" alt="Growth event"></button>
        </div>
    </div>
</section>

<section class="section section-light gallery-page-section">
    <div class="container">
        <div class="team-section-header">
            <span class="section-tag">Client Connect</span>
            <h2>Client Interactions</h2>
            <p>Snapshots representing our collaborative approach and client-focused advisory support.</p>
        </div>
        <div class="gallery-grid">
            <button class="gallery-card" type="button" data-gallery-src="{{ asset('img/corporate-law-and-roc-due-diligence_.png') }}" data-gallery-title="Client Interactions"><img src="{{ asset('img/corporate-law-and-roc-due-diligence_.png') }}" alt="Client interaction"></button>
            <button class="gallery-card" type="button" data-gallery-src="{{ asset('img/business-valuation_.png') }}" data-gallery-title="Client Interactions"><img src="{{ asset('img/business-valuation_.png') }}" alt="Business advisory interaction"></button>
            <button class="gallery-card" type="button" data-gallery-src="{{ asset('img/Accounting-2048x1024.png') }}" data-gallery-title="Client Interactions"><img src="{{ asset('img/Accounting-2048x1024.png') }}" alt="Client accounting discussion"></button>
        </div>
    </div>
</section>

<section class="section gallery-page-section">
    <div class="container">
        <div class="team-section-header">
            <span class="section-tag">Achievements</span>
            <h2>Certifications &amp; Achievements</h2>
            <p>Professional milestones, recognitions, and achievements that reflect our commitment to excellence.</p>
        </div>
        <div class="gallery-grid">
            <button class="gallery-card" type="button" data-gallery-src="{{ asset('img/audit.png') }}" data-gallery-title="Certifications & Achievements"><img src="{{ asset('img/audit.png') }}" alt="Certification and achievement"></button>
            <button class="gallery-card" type="button" data-gallery-src="{{ asset('img/income-tax-services_.png') }}" data-gallery-title="Certifications & Achievements"><img src="{{ asset('img/income-tax-services_.png') }}" alt="Professional achievement"></button>
            <button class="gallery-card" type="button" data-gallery-src="{{ asset('img/GST-services_.png') }}" data-gallery-title="Certifications & Achievements"><img src="{{ asset('img/GST-services_.png') }}" alt="Compliance achievement"></button>
        </div>
    </div>
</section>

<div class="gallery-lightbox" id="galleryLightbox" aria-hidden="true">
    <button class="gallery-lightbox-close" type="button" id="galleryLightboxClose" aria-label="Close image preview">&times;</button>
    <div class="gallery-lightbox-content">
        <img src="" alt="" id="galleryLightboxImage">
        <span id="galleryLightboxTitle"></span>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const galleryCards = document.querySelectorAll('.gallery-card');
    const galleryLightbox = document.getElementById('galleryLightbox');
    const galleryLightboxImage = document.getElementById('galleryLightboxImage');
    const galleryLightboxTitle = document.getElementById('galleryLightboxTitle');
    const galleryLightboxClose = document.getElementById('galleryLightboxClose');

    galleryCards.forEach((card) => {
        card.addEventListener('click', () => {
            galleryLightboxImage.src = card.dataset.gallerySrc;
            galleryLightboxImage.alt = card.querySelector('img').alt;
            galleryLightboxTitle.textContent = card.dataset.galleryTitle;
            galleryLightbox.classList.add('is-open');
            galleryLightbox.setAttribute('aria-hidden', 'false');
        });
    });

    galleryLightboxClose.addEventListener('click', () => {
        galleryLightbox.classList.remove('is-open');
        galleryLightbox.setAttribute('aria-hidden', 'true');
    });

    galleryLightbox.addEventListener('click', (event) => {
        if (event.target === galleryLightbox) {
            galleryLightbox.classList.remove('is-open');
            galleryLightbox.setAttribute('aria-hidden', 'true');
        }
    });
</script>
@endpush
