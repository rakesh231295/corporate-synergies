@extends('admin.layouts.app')
@section('title', $client->exists ? 'Edit Client' : 'Add Client')
@section('page-title', $client->exists ? 'Edit Client' : 'Add Client')

@section('content')
<div class="page-header">
    <div><h1>{{ $client->exists ? 'Edit: '.$client->name : 'Add New Client' }}</h1></div>
    <a href="{{ route('admin.clients.index') }}" class="btn-sm btn-outline btn-lg">← Back</a>
</div>
<form method="POST" action="{{ $client->exists ? route('admin.clients.update',$client) : route('admin.clients.store') }}" enctype="multipart/form-data">
    @csrf
    @if($client->exists) @method('PUT') @endif
    <div class="card">
        <div class="card-header"><span class="card-title">Client Details</span></div>
        <div class="form-grid form-grid-2">
            <div class="form-group"><label>Client Name *</label><input type="text" name="name" value="{{ old('name',$client->name) }}" required></div>
            <div class="form-group"><label>Industry</label><input type="text" name="industry" placeholder="e.g. Manufacturing, FMCG" value="{{ old('industry',$client->industry) }}"></div>
            <div class="form-group"><label>Logo Image</label><input type="file" name="logo" accept="image/*">@if($client->logo)<div class="current-img"><img src="{{ str_starts_with($client->logo,'img/') ? '../../'.$client->logo : asset('storage/'.$client->logo) }}" alt="" style="object-fit:contain;background:#f8f8f8;padding:4px;"></div>@endif</div>
            <div class="form-group"><label>Website URL</label><input type="url" name="website_url" placeholder="https://..." value="{{ old('website_url',$client->website_url) }}"></div>
            <div class="form-group"><label>Sort Order</label><input type="number" name="sort_order" value="{{ old('sort_order',$client->sort_order??0) }}" min="0"></div>
            <div class="form-group"><label>Status</label>
                <div class="form-check">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active',$client->is_active??true)?'checked':'' }}>
                    <label for="is_active">Active / Visible</label>
                </div>
            </div>
        </div>
        <div style="margin-top:20px;display:flex;gap:12px;">
            <button type="submit" class="btn-sm btn-primary btn-lg">{{ $client->exists?'Update':'Add Client' }}</button>
            <a href="{{ route('admin.clients.index') }}" class="btn-sm btn-outline btn-lg">Cancel</a>
        </div>
    </div>
</form>
@endsection
