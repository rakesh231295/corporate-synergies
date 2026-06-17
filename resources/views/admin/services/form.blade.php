@extends('admin.layouts.app')
@section('title', $service->exists ? 'Edit Service' : 'Add Service')
@section('page-title', $service->exists ? 'Edit Service' : 'Add New Service')

@section('content')
<div class="page-header">
    <div>
        <h1>{{ $service->exists ? 'Edit: ' . $service->title : 'Add New Service' }}</h1>
        <p>Fill the 3 content layers: Overview → Sub-Services → Benefits</p>
    </div>
    <a href="{{ route('admin.services.index') }}" class="btn-sm btn-outline btn-lg">← Back</a>
</div>

<form method="POST" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" enctype="multipart/form-data">
    @csrf
    @if($service->exists) @method('PUT') @endif

    <!-- Basic Info -->
    <div class="card" style="margin-bottom:24px;">
        <div class="card-header"><span class="card-title">Basic Information</span></div>
        <div class="form-grid form-grid-2">
            <div class="form-group">
                <label for="title">Service Title *</label>
                <input type="text" name="title" id="title" value="{{ old('title', $service->title) }}" required>
            </div>
            <div class="form-group">
                <label for="sort_order">Sort Order</label>
                <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $service->sort_order ?? 0) }}" min="0">
            </div>
            <div class="form-group full">
                <label for="short_description">Short Description (shown on cards)</label>
                <textarea name="short_description" id="short_description" rows="2">{{ old('short_description', $service->short_description) }}</textarea>
            </div>
            <div class="form-group">
                <label for="image">Service Card Image</label>
                <input type="file" name="image" id="image" accept="image/*">
                @if($service->image)
                    <div class="current-img"><img src="{{ str_starts_with($service->image,'img/') ? '../../'.$service->image : asset('storage/'.$service->image) }}" alt=""></div>
                @endif
            </div>
            <div class="form-group">
                <label for="hero_image">Hero/Banner Image</label>
                <input type="file" name="hero_image" id="hero_image" accept="image/*">
                @if($service->hero_image)
                    <div class="current-img"><img src="{{ str_starts_with($service->hero_image,'img/') ? '../../'.$service->hero_image : asset('storage/'.$service->hero_image) }}" alt=""></div>
                @endif
            </div>
            <div class="form-group">
                <label>Show on Homepage</label>
                <div class="form-check">
                    <input type="hidden" name="show_on_home" value="0">
                    <input type="checkbox" name="show_on_home" id="show_on_home" value="1" {{ old('show_on_home', $service->show_on_home) ? 'checked' : '' }}>
                    <label for="show_on_home">Display on homepage services grid</label>
                </div>
            </div>
            <div class="form-group">
                <label>Status</label>
                <div class="form-check">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }}>
                    <label for="is_active">Active (visible on website)</label>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Bar -->
    <div class="card" style="margin-bottom:24px;">
        <div class="card-header"><span class="card-title">Stats Bar (4 metrics shown below hero)</span></div>
        <div class="form-grid form-grid-2">
            <div class="form-group"><label>Stat 1 — Number / Label</label>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
                    <input type="text" name="stat1_num" placeholder="e.g. SAs" value="{{ old('stat1_num', $service->stat1_num) }}">
                    <input type="text" name="stat1_label" placeholder="e.g. Audit Standards" value="{{ old('stat1_label', $service->stat1_label) }}">
                </div>
            </div>
            <div class="form-group"><label>Stat 2 — Number / Label</label>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
                    <input type="text" name="stat2_num" placeholder="e.g. CA-Led" value="{{ old('stat2_num', $service->stat2_num) }}">
                    <input type="text" name="stat2_label" placeholder="e.g. Rigorous Testing" value="{{ old('stat2_label', $service->stat2_label) }}">
                </div>
            </div>
            <div class="form-group"><label>Stat 3 — Number / Label</label>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
                    <input type="text" name="stat3_num" placeholder="e.g. Analytics" value="{{ old('stat3_num', $service->stat3_num) }}">
                    <input type="text" name="stat3_label" placeholder="e.g. Value-Added" value="{{ old('stat3_label', $service->stat3_label) }}">
                </div>
            </div>
            <div class="form-group"><label>Stat 4 — Number / Label</label>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
                    <input type="text" name="stat4_num" placeholder="e.g. On-Time" value="{{ old('stat4_num', $service->stat4_num) }}">
                    <input type="text" name="stat4_label" placeholder="e.g. Deadlines" value="{{ old('stat4_label', $service->stat4_label) }}">
                </div>
            </div>
        </div>
    </div>

    <!-- LAYER 1: Overview/Description -->
    <div class="card" style="margin-bottom:24px;">
        <div class="card-header">
            <span class="card-title">
                <span class="section-divider-badge" style="margin-right:8px;background:rgba(200,148,62,0.15);color:var(--gold);padding:3px 12px;border-radius:20px;font-size:0.75rem;font-weight:700;">LAYER 1</span>
                Overview / Description
            </span>
        </div>
        <p style="color:var(--text-light);font-size:0.82rem;margin-bottom:16px;">Main overview content — shown in the top section of the service page with a checklist feel.</p>
        <div class="form-group">
            <label for="description">Overview Content</label>
            <textarea name="description" id="description" class="summernote">{{ old('description', $service->description) }}</textarea>
        </div>
    </div>

    <!-- LAYER 2: Services Include -->
    <div class="card" style="margin-bottom:24px;">
        <div class="card-header">
            <span class="card-title">
                <span class="section-divider-badge" style="margin-right:8px;background:rgba(12,30,54,0.08);color:var(--navy);padding:3px 12px;border-radius:20px;font-size:0.75rem;font-weight:700;">LAYER 2</span>
                What We Cover / Services Include
            </span>
        </div>
        <p style="color:var(--text-light);font-size:0.82rem;margin-bottom:16px;">List of specific sub-services within this category. Displayed as a grid of numbered service cards.</p>
        <div class="form-group">
            <label for="services_include">Services Include Content</label>
            <textarea name="services_include" id="services_include" class="summernote">{{ old('services_include', $service->services_include) }}</textarea>
        </div>
    </div>

    <!-- LAYER 3: Benefits + Who Can Benefit + Why Choose Us -->
    <div class="card" style="margin-bottom:24px;">
        <div class="card-header">
            <span class="card-title">
                <span class="section-divider-badge" style="margin-right:8px;background:#f0fff4;color:#276749;padding:3px 12px;border-radius:20px;font-size:0.75rem;font-weight:700;">LAYER 3</span>
                Benefits, Who Can Benefit & Why Choose Us
            </span>
        </div>
        <div class="form-grid" style="gap:20px;">
            <div class="form-group">
                <label for="benefits">Key Benefits</label>
                <p class="form-help">Shown as a 4-column benefits strip with icons.</p>
                <textarea name="benefits" id="benefits" class="summernote" style="margin-top:8px">{{ old('benefits', $service->benefits) }}</textarea>
            </div>
            <div class="form-group">
                <label for="who_can_benefit">Who Can Benefit</label>
                <p class="form-help">Shown in a dark navy section — describe ideal clients.</p>
                <textarea name="who_can_benefit" id="who_can_benefit" class="summernote" style="margin-top:8px">{{ old('who_can_benefit', $service->who_can_benefit) }}</textarea>
            </div>
            <div class="form-group">
                <label for="why_choose_us">Why Choose Corporate Synergies</label>
                <p class="form-help">Numbered list of reasons. Shown as "Our Edge" section.</p>
                <textarea name="why_choose_us" id="why_choose_us" class="summernote" style="margin-top:8px">{{ old('why_choose_us', $service->why_choose_us) }}</textarea>
            </div>
            <div class="form-group">
                <label for="faq">FAQ (Frequently Asked Questions)</label>
                <p class="form-help">Format: Q: question here A: answer here (one per line pair)</p>
                <textarea name="faq" id="faq" rows="6" placeholder="Q: When is a tax audit required?&#10;A: If business turnover exceeds INR 1 crore...&#10;&#10;Q: Next question?&#10;A: Answer here...">{{ old('faq', $service->faq) }}</textarea>
            </div>
        </div>
    </div>

    <div style="display:flex;gap:12px;">
        <button type="submit" class="btn-sm btn-primary btn-lg">
            {{ $service->exists ? 'Update Service' : 'Create Service' }}
        </button>
        <a href="{{ route('admin.services.index') }}" class="btn-sm btn-outline btn-lg">Cancel</a>
    </div>
</form>
@endsection
