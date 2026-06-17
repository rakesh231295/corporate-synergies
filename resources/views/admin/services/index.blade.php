@extends('admin.layouts.app')
@section('title', 'Services')
@section('page-title', 'Services Management')

@section('content')
<div class="page-header">
    <div>
        <h1>Services</h1>
        <p>Manage all service pages and their content (3-layer structure)</p>
    </div>
    <a href="{{ route('admin.services.create') }}" class="btn-sm btn-primary btn-lg">+ Add New Service</a>
</div>

<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Image</th>
                <th>Service Title</th>
                <th>Short Description</th>
                <th>Order</th>
                <th>Home</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($services as $service)
            <tr>
                <td style="color:var(--text-light)">{{ str_pad($service->sort_order, 2, '0', STR_PAD_LEFT) }}</td>
                <td>
                    @if($service->image)
                        @php $imgSrc = str_starts_with($service->image, 'img/') ? '../../' . $service->image : asset('storage/' . $service->image); @endphp
                        <img src="{{ $imgSrc }}" alt="" class="table-img">
                    @else
                        <div style="width:48px;height:40px;background:#f1f5f9;border-radius:8px;"></div>
                    @endif
                </td>
                <td>
                    <strong>{{ $service->title }}</strong>
                    <div style="color:var(--text-light);font-size:0.75rem">/service/{{ $service->slug }}</div>
                </td>
                <td style="max-width:260px;color:var(--text-light);font-size:0.82rem">{{ Str::limit($service->short_description, 80) }}</td>
                <td>{{ $service->sort_order }}</td>
                <td>
                    @if($service->show_on_home)
                        <span class="badge badge-active">Yes</span>
                    @else
                        <span class="badge badge-inactive">No</span>
                    @endif
                </td>
                <td>
                    <span class="badge {{ $service->is_active ? 'badge-active' : 'badge-inactive' }}">
                        {{ $service->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td>
                    <div class="action-group">
                        <a href="{{ route('admin.services.edit', $service) }}" class="btn-sm btn-outline">Edit</a>
                        <form method="POST" action="{{ route('admin.services.destroy', $service) }}" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-sm btn-danger confirm-delete">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" style="text-align:center;color:var(--text-light);padding:32px">No services found. <a href="{{ route('admin.services.create') }}">Add one</a></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
