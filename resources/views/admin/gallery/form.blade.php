@extends('admin.layouts.app')
@section('title', $item->exists ? 'Edit Photo' : 'Add Photo')
@section('page-title', $item->exists ? 'Edit Gallery Photo' : 'Add Gallery Photo')

@section('content')
<div class="page-header">
    <div><h1>{{ $item->exists ? 'Edit Photo' : 'Add Gallery Photo' }}</h1></div>
    <a href="{{ route('admin.gallery.index') }}" class="btn-sm btn-outline btn-lg">← Back</a>
</div>

<form method="POST" action="{{ $item->exists ? route('admin.gallery.update',$item) : route('admin.gallery.store') }}" enctype="multipart/form-data">
    @csrf
    @if($item->exists) @method('PUT') @endif

    <div class="card">
        <div class="card-header"><span class="card-title">Photo Details</span></div>
        <div class="form-grid form-grid-2">
            <div class="form-group">
                <label>Title *</label>
                <input type="text" name="title" value="{{ old('title',$item->title) }}" required>
            </div>
            <div class="form-group">
                <label>Category *</label>
                <select name="category" required>
                    @foreach(['Team & Office','Events & Engagements','Client Interactions','Certifications & Achievements'] as $cat)
                        <option value="{{ $cat }}" {{ old('category',$item->category)===$cat?'selected':'' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Photo *</label>
                <input type="file" name="image" accept="image/*" {{ $item->exists?'':'required' }}>
                @if($item->image)<div class="current-img"><img src="{{ str_starts_with($item->image,'img/') ? '../../'.$item->image : asset('storage/'.$item->image) }}" alt=""></div>@endif
            </div>
            <div class="form-group">
                <label>Alt Text (accessibility)</label>
                <input type="text" name="alt_text" value="{{ old('alt_text',$item->alt_text) }}" placeholder="Describe the image...">
            </div>
            <div class="form-group">
                <label>Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order',$item->sort_order??0) }}" min="0">
            </div>
            <div class="form-group">
                <label>Status</label>
                <div class="form-check">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active',$item->is_active??true)?'checked':'' }}>
                    <label for="is_active">Visible on gallery page</label>
                </div>
            </div>
        </div>
        <div style="margin-top:20px;display:flex;gap:12px;">
            <button type="submit" class="btn-sm btn-primary btn-lg">{{ $item->exists?'Update':'Add Photo' }}</button>
            <a href="{{ route('admin.gallery.index') }}" class="btn-sm btn-outline btn-lg">Cancel</a>
        </div>
    </div>
</form>
@endsection
