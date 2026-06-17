@extends('admin.layouts.app')
@section('title','Clients')
@section('page-title','Clients & Logos')

@section('content')
<div class="page-header">
    <div><h1>Clients</h1><p>Manage client logos shown on clientele page</p></div>
    <a href="{{ route('admin.clients.create') }}" class="btn-sm btn-primary btn-lg">+ Add Client</a>
</div>
<div class="card">
    <table class="data-table">
        <thead><tr><th>Logo</th><th>Name</th><th>Industry</th><th>Website</th><th>Order</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
            @forelse($clients as $client)
            <tr>
                <td>@if($client->logo)<img src="{{ str_starts_with($client->logo,'img/logo/') ? '../../'.$client->logo : asset('storage/'.$client->logo) }}" class="table-img" style="object-fit:contain;background:#f8f8f8;padding:4px;" alt="">@else<div style="width:48px;height:40px;background:#f1f5f9;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:0.7rem;color:var(--text-light)">No Logo</div>@endif</td>
                <td><strong>{{ $client->name }}</strong></td>
                <td style="color:var(--text-light);font-size:0.82rem">{{ $client->industry ?? '—' }}</td>
                <td style="font-size:0.82rem">@if($client->website_url)<a href="{{ $client->website_url }}" target="_blank" style="color:var(--gold)">Visit</a>@else —@endif</td>
                <td>{{ $client->sort_order }}</td>
                <td><span class="badge {{ $client->is_active?'badge-active':'badge-inactive' }}">{{ $client->is_active?'Active':'Hidden' }}</span></td>
                <td>
                    <div class="action-group">
                        <a href="{{ route('admin.clients.edit',$client) }}" class="btn-sm btn-outline">Edit</a>
                        <form method="POST" action="{{ route('admin.clients.destroy',$client) }}" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-sm btn-danger confirm-delete">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;color:var(--text-light);padding:32px">No clients added yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
