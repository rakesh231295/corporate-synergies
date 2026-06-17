@extends('admin.layouts.app')
@section('title','Gallery')
@section('page-title','Gallery Management')

@section('content')
<div class="page-header">
    <div><h1>Gallery</h1><p>Manage gallery photos by category</p></div>
    <a href="{{ route('admin.gallery.create') }}" class="btn-sm btn-primary btn-lg">+ Add Photo</a>
</div>
<div class="card">
    <table class="data-table">
        <thead><tr><th>Image</th><th>Title</th><th>Category</th><th>Order</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
            @forelse($items as $item)
            <tr>
                <td><img src="{{ str_starts_with($item->image,'img/') ? '../../'.$item->image : asset('storage/'.$item->image) }}" class="table-img" alt="{{ $item->alt_text }}"></td>
                <td><strong>{{ $item->title }}</strong></td>
                <td><span class="badge badge-gold">{{ $item->category }}</span></td>
                <td>{{ $item->sort_order }}</td>
                <td><span class="badge {{ $item->is_active?'badge-active':'badge-inactive' }}">{{ $item->is_active?'Visible':'Hidden' }}</span></td>
                <td>
                    <div class="action-group">
                        <a href="{{ route('admin.gallery.edit',$item) }}" class="btn-sm btn-outline">Edit</a>
                        <form method="POST" action="{{ route('admin.gallery.destroy',$item) }}" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-sm btn-danger confirm-delete">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;color:var(--text-light);padding:32px">No gallery items.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
