@extends('web.layouts.app')
@section('title', 'Our Clients | Corporate Synergies')

@section('content')

<section class="about-hero">
    <div class="about-hero-backdrop">
        <img src="{{ asset('img/about-hero-bg.png') }}" alt="Corporate Synergies clients">
    </div>
    <div class="about-hero-overlay"></div>
    <div class="container about-hero-content">
        <span class="section-tag section-tag-light">Clientele</span>
        <h1>Our Clients</h1>
        <p>We have worked with a diverse portfolio of clients across industries, helping them navigate complex financial and regulatory challenges. Our experience with both domestic and multinational organizations reflects our ability to deliver consistent value.</p>
        <div class="about-hero-breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            <span>Clientele</span>
        </div>
    </div>
</section>

<section class="section section-light clientele-logo-section">
    <div class="container">
        <div class="team-section-header">
            <span class="section-tag">Trusted Portfolio</span>
            <h2>Logos to be Displayed</h2>
            <p>Our clients represent diverse sectors, business models, and growth stages across domestic and multinational markets.</p>
        </div>
        <div class="client-logo-grid">
            <div class="client-logo-card"><img src="{{ asset('img/logo/ACC_Limited_logo.svg.png') }}" alt="ACC Limited"></div>
            <div class="client-logo-card"><img src="{{ asset('img/logo/GPIL.NS_BIG-8c856867.png') }}" alt="GPIL"></div>
            <div class="client-logo-card"><img src="{{ asset('img/logo/Greentech.png') }}" alt="Greentech"></div>
            <div class="client-logo-card"><img src="{{ asset('img/logo/Indorama_Ventures_Logo.svg.png') }}" alt="Indorama Ventures"></div>
            <div class="client-logo-card"><img src="{{ asset('img/logo/Linde-Logo-old.png') }}" alt="Linde"></div>
            <div class="client-logo-card"><img src="{{ asset('img/logo/NESTASIA.png') }}" alt="Nestasia"></div>
            <div class="client-logo-card"><img src="{{ asset('img/logo/Reckitt-Benckiser-Logo-2009.png') }}" alt="Reckitt Benckiser"></div>
            <div class="client-logo-card"><img src="{{ asset('img/logo/Rupa.png') }}" alt="Rupa"></div>
            <div class="client-logo-card"><img src="{{ asset('img/logo/SALARPURIA.png') }}" alt="Salarpuria"></div>
            <div class="client-logo-card"><img src="{{ asset('img/logo/SPML.png') }}" alt="SPML"></div>
            <div class="client-logo-card"><img src="{{ asset('img/logo/TEXMACO.png') }}" alt="Texmaco"></div>
            <div class="client-logo-card"><img src="{{ asset('img/logo/Titagarh_Wagons-Logo.wine.png') }}" alt="Titagarh Wagons"></div>
            <div class="client-logo-card"><img src="{{ asset('img/logo/Vesuvius_plc_logo.png') }}" alt="Vesuvius"></div>
            <div class="client-logo-card"><img src="{{ asset('img/logo/Vikram_Solar_logo.svg.png') }}" alt="Vikram Solar"></div>
            <div class="client-logo-card"><img src="{{ asset('img/logo/image-Photoroom (44).png') }}" alt="Client logo"></div>
            <div class="client-logo-card"><img src="{{ asset('img/logo/infosys-logo-png.png') }}" alt="Infosys"></div>
            <div class="client-logo-card"><img src="{{ asset('img/logo/logo (4).png') }}" alt="Client logo"></div>
            <div class="client-logo-card"><img src="{{ asset('img/logo/new_organisation_image-ZDw6uZtEGH1458393478CCbu4TNQgY.png') }}" alt="Client logo"></div>
        </div>
    </div>
</section>

<section class="section cta-section" id="contact">
    <div class="container cta-card">
        <div>
            <span class="section-tag section-tag-light">Partner With Us</span>
            <h2>Ready to Work Together?</h2>
            <p>Connect with us for trusted advisory and compliance support tailored to your business needs.</p>
        </div>
        <a href="{{ route('contact') }}" class="btn btn-light">Book a Consultation</a>
    </div>
</section>

@endsection
