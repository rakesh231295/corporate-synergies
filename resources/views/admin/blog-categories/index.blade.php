@extends('admin.layouts.app')
@section('title', 'Blog Categories')
@section('page-title', 'Blog Categories')

@section('content')
<div class="page-header">
    <div>
        <h1>Blog Categories</h1>
        <p>Manage categories used in blog posts</p>
    </div>
    <a href="{{ route('admin.blog-categories.create') }}" class="btn-sm btn-primary btn-lg">+ Add Category</a>
</div>

<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Slug</th>
                <th>Description</th>
                <th>Posts</th>
                <th>Order</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
            <tr>
                <td><strong>{{ $category->name }}</strong></td>
                <td style="color:var(--text-light);font-size:0.82rem">{{ $category->slug }}</td>
                <td style="color:var(--text-light);font-size:0.82rem;max-width:200px">{{ Str::limit($category->description, 60) ?? '—' }}</td>
                <td>
                    <span class="badge badge-gold">{{ $category->blogs_count }} posts</span>
                </td>
                <td>{{ $category->sort_order }}</td>
                <td>
                    <span class="badge {{ $category->is_active ? 'badge-active' : 'badge-inactive' }}">
                        {{ $category->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td>
                    <div class="action-group">
                        <a href="{{ route('admin.blog-categories.edit', $category) }}" class="btn-sm btn-outline">Edit</a>
                        <form method="POST" action="{{ route('admin.blog-categories.destroy', $category) }}" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-sm btn-danger confirm-delete">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;color:var(--text-light);padding:32px">
                    No categories yet. <a href="{{ route('admin.blog-categories.create') }}">Add one</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
