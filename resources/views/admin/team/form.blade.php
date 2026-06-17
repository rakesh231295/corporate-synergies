@extends('admin.layouts.app')
@section('title', $member->exists ? 'Edit Member' : 'Add Member')
@section('page-title', $member->exists ? 'Edit Team Member' : 'Add Team Member')

@section('content')
<div class="page-header">
    <div><h1>{{ $member->exists ? 'Edit: '.$member->name : 'Add Team Member' }}</h1></div>
    <a href="{{ route('admin.team.index') }}" class="btn-sm btn-outline btn-lg">← Back</a>
</div>

<form method="POST" action="{{ $member->exists ? route('admin.team.update',$member) : route('admin.team.store') }}" enctype="multipart/form-data">
    @csrf
    @if($member->exists) @method('PUT') @endif

    <div class="card" style="margin-bottom:24px;">
        <div class="card-header"><span class="card-title">Member Details</span></div>
        <div class="form-grid form-grid-2">
            <div class="form-group">
                <label>Full Name *</label>
                <input type="text" name="name" value="{{ old('name',$member->name) }}" required>
            </div>
            <div class="form-group">
                <label>Role / Designation *</label>
                <input type="text" name="role" placeholder="e.g. Founding Partner" value="{{ old('role',$member->role) }}" required>
            </div>
            <div class="form-group">
                <label>Role Badge Label</label>
                <input type="text" name="role_badge" placeholder="e.g. Founding Partner" value="{{ old('role_badge',$member->role_badge) }}">
            </div>
            <div class="form-group">
                <label>Member Type *</label>
                <select name="type" required>
                    <option value="leadership" {{ old('type',$member->type) === 'leadership' ? 'selected' : '' }}>Leadership (featured large cards)</option>
                    <option value="founding"   {{ old('type',$member->type) === 'founding' ? 'selected' : '' }}>Founding Partner (compact cards)</option>
                </select>
            </div>
            <div class="form-group">
                <label>Photo</label>
                <input type="file" name="photo" accept="image/*">
                @if($member->photo)<div class="current-img"><img src="{{ str_starts_with($member->photo,'img/') ? '../../'.$member->photo : asset('storage/'.$member->photo) }}" alt="" style="border-radius:50%;"></div>@endif
            </div>
            <div class="form-group">
                <label>LinkedIn URL</label>
                <input type="url" name="linkedin_url" placeholder="https://linkedin.com/in/..." value="{{ old('linkedin_url',$member->linkedin_url) }}">
            </div>
            <div class="form-group">
                <label>Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order',$member->sort_order ?? 0) }}" min="0">
            </div>
            <div class="form-group">
                <label>Status</label>
                <div class="form-check">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $member->is_active ?? true) ? 'checked' : '' }}>
                    <label for="is_active">Active / Visible on website</label>
                </div>
            </div>
            <div class="form-group full">
                <label>Biography</label>
                <textarea name="bio" class="summernote">{{ old('bio',$member->bio) }}</textarea>
            </div>
        </div>
    </div>

    <div style="display:flex;gap:12px;">
        <button type="submit" class="btn-sm btn-primary btn-lg">{{ $member->exists ? 'Update Member' : 'Add Member' }}</button>
        <a href="{{ route('admin.team.index') }}" class="btn-sm btn-outline btn-lg">Cancel</a>
    </div>
</form>
@endsection
