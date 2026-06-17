@extends('admin.layouts.app')
@section('title', $blog->exists ? 'Edit Post' : 'New Post')
@section('page-title', $blog->exists ? 'Edit Blog Post' : 'New Blog Post')

@section('content')
<div class="page-header">
    <div><h1>{{ $blog->exists ? 'Edit: ' . Str::limit($blog->title, 40) : 'New Blog Post' }}</h1></div>
    <div style="display:flex;gap:10px">
        <a href="{{ route('admin.blog-categories.index') }}" class="btn-sm btn-outline btn-lg">Manage Categories</a>
        <a href="{{ route('admin.blogs.index') }}" class="btn-sm btn-outline btn-lg">← Back</a>
    </div>
</div>

<form method="POST" action="{{ $blog->exists ? route('admin.blogs.update', $blog) : route('admin.blogs.store') }}" enctype="multipart/form-data">
    @csrf
    @if($blog->exists) @method('PUT') @endif

    <div class="card" style="margin-bottom:24px;">
        <div class="card-header"><span class="card-title">Post Details</span></div>
        <div class="form-grid form-grid-2">
            <div class="form-group full">
                <label>Post Title *</label>
                <input type="text" name="title" value="{{ old('title', $blog->title) }}" required>
                @error('title')<span style="color:#c53030;font-size:0.78rem">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label>Category *</label>
                @if($categories->count())
                <select name="blog_category_id" required>
                    <option value="">-- Select Category --</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('blog_category_id', $blog->blog_category_id) == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                    @endforeach
                </select>
                @else
                <div style="padding:10px 14px;background:#fff8f0;border:1px solid #fbd38d;border-radius:10px;font-size:0.85rem;color:#744210;">
                    No categories found.
                    <a href="{{ route('admin.blog-categories.create') }}" style="color:var(--gold);font-weight:600">Create a category first →</a>
                </div>
                <input type="hidden" name="blog_category_id" value="">
                @endif
            </div>

            <div class="form-group">
                <label>Tag (optional)</label>
                <input type="text" name="tag" placeholder="e.g. GST, FEMA, Startup" value="{{ old('tag', $blog->tag) }}">
            </div>

            <div class="form-group full">
                <label>Excerpt (short summary shown on listing)</label>
                <textarea name="excerpt" rows="2" placeholder="Brief description...">{{ old('excerpt', $blog->excerpt) }}</textarea>
            </div>

            <div class="form-group">
                <label>Featured Image</label>
                <input type="file" name="image" accept="image/*">
                @if($blog->image)
                <div class="current-img"><img src="{{ asset('storage/' . $blog->image) }}" alt=""></div>
                @endif
            </div>

            <div class="form-group">
                <label>Published Date</label>
                <input type="date" name="published_at" value="{{ old('published_at', $blog->published_at?->format('Y-m-d') ?? date('Y-m-d')) }}">
            </div>

            <div class="form-group">
                <label>Status</label>
                <div class="form-check">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $blog->is_active ?? true) ? 'checked' : '' }}>
                    <label for="is_active">Active / Published</label>
                </div>
            </div>

            <div class="form-group">
                <label>Featured Post</label>
                <div class="form-check">
                    <input type="hidden" name="is_featured" value="0">
                    <input type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured', $blog->is_featured) ? 'checked' : '' }}>
                    <label for="is_featured">Show as featured (large card on blog page)</label>
                </div>
            </div>
        </div>
    </div>

    <div class="card" style="margin-bottom:24px;">
        <div class="card-header"><span class="card-title">Post Content</span></div>
        <div class="form-group">
            <textarea name="content" id="content" class="summernote">{{ old('content', $blog->content) }}</textarea>
            @error('content')<span style="color:#c53030;font-size:0.78rem">{{ $message }}</span>@enderror
        </div>
    </div>

    <div style="display:flex;gap:12px;">
        <button type="submit" class="btn-sm btn-primary btn-lg">{{ $blog->exists ? 'Update Post' : 'Publish Post' }}</button>
        <a href="{{ route('admin.blogs.index') }}" class="btn-sm btn-outline btn-lg">Cancel</a>
    </div>
</form>
@endsection
