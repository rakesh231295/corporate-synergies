@extends('web.layouts.app')
@section('title', 'Contact Us | Corporate Synergies')

@section('content')

<section class="about-hero">
    <div class="about-hero-backdrop">
        <img src="{{ asset('img/about-hero-bg.png') }}" alt="Contact Corporate Synergies">
    </div>
    <div class="about-hero-overlay"></div>
    <div class="container about-hero-content">
        <span class="section-tag section-tag-light">Contact Us</span>
        <h1>Contact Us</h1>
        <p>Connect with Corporate Synergies for professional advisory, compliance, and strategic business support.</p>
        <div class="about-hero-breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            <span>Contact</span>
        </div>
    </div>
</section>

<section class="section section-light contact-page-section">
    <div class="container contact-page-grid">
        <div class="contact-details-panel">
            <span class="section-tag">Contact Details</span>
            <h2>Get in Touch</h2>
            <p>Reach out to us for advisory, compliance, audit, tax, and business support requirements.</p>
            <div class="contact-detail-list">
                <div class="contact-detail-item">
                    <strong>Phone</strong>
                    <a href="tel:+919876543210">+91 98765 43210</a>
                </div>
                <div class="contact-detail-item">
                    <strong>Email</strong>
                    <a href="mailto:info@corporatesynergies.in">info@corporatesynergies.in</a>
                </div>
                <div class="contact-detail-item">
                    <strong>Office Address</strong>
                    <span>Raipur, Chhattisgarh, India</span>
                </div>
                <div class="contact-detail-item">
                    <strong>Working Hours</strong>
                    <span>Mon – Sat: 10:00 AM – 7:00 PM</span>
                </div>
            </div>
        </div>

        <div class="contact-form-panel">
            <span class="section-tag">Contact Form</span>
            <h2>Send Your Requirement</h2>

            @if(session('success'))
            <div style="background:#f0fff4;border:1px solid #9ae6b4;color:#276749;padding:14px 18px;border-radius:12px;margin-bottom:20px;font-size:0.9rem;font-weight:500;">
                ✓ {{ session('success') }}
            </div>
            @endif

            <form class="contact-form" action="{{ route('contact.submit') }}" method="POST">
                @csrf
                <div class="form-field">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Enter your name">
                </div>
                <div class="form-field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Enter your email">
                </div>
                <div class="form-field">
                    <label for="phone">Phone</label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="Enter your phone number">
                </div>
                <div class="form-field">
                    <label for="service">Service Required</label>
                    <select id="service" name="service">
                        <option value="">Select a service</option>
                        <option>Corporate Law &amp; ROC Compliance</option>
                        <option>Startup Implementation Services</option>
                        <option>Merchant Banking</option>
                        <option>Accounting Services</option>
                        <option>Insurance Advisory</option>
                        <option>Audit Services</option>
                        <option>Business Process &amp; Internal Control</option>
                        <option>IT &amp; Digitalization</option>
                        <option>ESG Advisory</option>
                        <option>Internal Audit</option>
                        <option>Risk Management</option>
                        <option>Corporate Governance</option>
                        <option>Other Compliance Services</option>
                        <option>Business Valuation</option>
                        <option>GST Services</option>
                        <option>Income Tax Services</option>
                        <option>Personal Income Tax Services</option>
                        <option>Corporate Income Tax Services</option>
                        <option>RBI / FEMA / Exchange Control Services</option>
                        <option>M&amp;A / Corporate Structuring</option>
                    </select>
                </div>
                <div class="form-field form-field-full">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" rows="5" placeholder="Write your message">{{ old('message') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">Schedule a Consultation</button>
            </form>
        </div>
    </div>
</section>

<section class="section cta-section" id="schedule-consultation">
    <div class="container cta-card">
        <div>
            <span class="section-tag section-tag-light">Let's Work Together</span>
            <h2>Schedule a Consultation</h2>
            <p>Let's discuss your requirements and identify the right advisory and compliance support for your business.</p>
        </div>
        <a href="mailto:info@corporatesynergies.in" class="btn btn-light">Schedule a Consultation</a>
    </div>
</section>

@endsection
