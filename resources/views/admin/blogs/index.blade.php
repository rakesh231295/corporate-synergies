@extends('admin.layouts.app')
@section('title', 'Blog Posts')
@section('page-title', 'Blog & Insights')

@section('content')
<div class="page-header">
    <div><h1>Blog Posts</h1><p>Manage all blog and insights articles</p></div>
    <div style="display:flex;gap:10px">
        <a href="{{ route('admin.blog-categories.index') }}" class="btn-sm btn-outline btn-lg">Manage Categories</a>
        <a href="{{ route('admin.blogs.create') }}" class="btn-sm btn-primary btn-lg">+ New Post</a>
    </div>
</div>

<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>Image</th>
                <th>Title</th>
                <th>Category</th>
                <th>Tag</th>
                <th>Featured</th>
                <th>Published</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($blogs as $blog)
            <tr>
                <td>
                    @if($blog->image)
                    <img src="{{ asset('storage/' . $blog->image) }}" class="table-img" alt="">
                    @else
                    <div style="width:48px;height:40px;background:#f1f5f9;border-radius:8px;"></div>
                    @endif
                </td>
                <td>
                    <strong>{{ Str::limit($blog->title, 50) }}</strong>
                    @if($blog->tag)
                    <div style="color:var(--text-light);font-size:0.75rem"># {{ $blog->tag }}</div>
                    @endif
                </td>
                <td>
                    @if($blog->blogCategory)
                    <span class="badge badge-gold">{{ $blog->blogCategory->name }}</span>
                    @elseif($blog->category)
                    <span class="badge" style="background:#f1f5f9;color:var(--text-light);border:1px solid var(--border)">{{ $blog->category }}</span>
                    @else
                    <span style="color:var(--text-light);font-size:0.8rem">—</span>
                    @endif
                </td>
                <td style="color:var(--text-light);font-size:0.8rem">{{ $blog->tag ?? '—' }}</td>
                <td>
                    @if($blog->is_featured)
                    <span class="badge badge-active">Featured</span>
                    @else
                    <span style="color:var(--text-light);font-size:0.8rem">—</span>
                    @endif
                </td>
                <td style="color:var(--text-light);font-size:0.82rem">{{ $blog->published_at?->format('d M Y') }}</td>
                <td>
                    <span class="badge {{ $blog->is_active ? 'badge-active' : 'badge-inactive' }}">
                        {{ $blog->is_active ? 'Active' : 'Draft' }}
                    </span>
                </td>
                <td>
                    <div class="action-group">
                        <a href="{{ route('admin.blogs.edit', $blog) }}" class="btn-sm btn-outline">Edit</a>
                        <form method="POST" action="{{ route('admin.blogs.destroy', $blog) }}" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-sm btn-danger confirm-delete">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center;color:var(--text-light);padding:32px">
                    No blog posts yet. <a href="{{ route('admin.blogs.create') }}">Create one</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
