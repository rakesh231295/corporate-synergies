@extends('admin.layouts.app')
@section('title', $category->exists ? 'Edit Category' : 'Add Category')
@section('page-title', $category->exists ? 'Edit Category' : 'Add Blog Category')

@section('content')
<div class="page-header">
    <div>
        <h1>{{ $category->exists ? 'Edit: ' . $category->name : 'Add New Category' }}</h1>
        <p>Categories are shown as tags on blog posts and used for filtering</p>
    </div>
    <a href="{{ route('admin.blog-categories.index') }}" class="btn-sm btn-outline btn-lg">← Back</a>
</div>

<form method="POST" action="{{ $category->exists ? route('admin.blog-categories.update', $category) : route('admin.blog-categories.store') }}">
    @csrf
    @if($category->exists) @method('PUT') @endif

    <div class="card" style="max-width:680px;">
        <div class="card-header"><span class="card-title">Category Details</span></div>
        <div class="form-grid form-grid-2">
            <div class="form-group full">
                <label for="name">Category Name *</label>
                <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" placeholder="e.g. Tax & Compliance" required>
                @error('name')<span style="color:#c53030;font-size:0.78rem">{{ $message }}</span>@enderror
            </div>
            <div class="form-group full">
                <label for="description">Description (optional)</label>
                <textarea name="description" id="description" rows="2" placeholder="Short description of this category...">{{ old('description', $category->description) }}</textarea>
            </div>
            <div class="form-group">
                <label for="sort_order">Sort Order</label>
                <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}" min="0">
                <span class="form-help">Lower number shows first</span>
            </div>
            <div class="form-group">
                <label>Status</label>
                <div class="form-check" style="margin-top:8px">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }}>
                    <label for="is_active">Active (visible in blog filters)</label>
                </div>
            </div>
        </div>

        @if($category->exists)
        <div style="margin-top:16px;padding-top:16px;border-top:1px solid var(--border);font-size:0.82rem;color:var(--text-light);">
            Slug: <strong style="color:var(--navy)">{{ $category->slug }}</strong>
            &nbsp;·&nbsp;
            Posts using this category: <strong style="color:var(--navy)">{{ $category->blogs()->count() }}</strong>
        </div>
        @endif

        <div style="margin-top:24px;display:flex;gap:12px;">
            <button type="submit" class="btn-sm btn-primary btn-lg">
                {{ $category->exists ? 'Update Category' : 'Create Category' }}
            </button>
            <a href="{{ route('admin.blog-categories.index') }}" class="btn-sm btn-outline btn-lg">Cancel</a>
        </div>
    </div>
</form>
@endsection
