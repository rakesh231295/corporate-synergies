@extends('admin.layouts.app')
@section('title','Team Members')
@section('page-title','Team Members')

@section('content')
<div class="page-header">
    <div><h1>Team Members</h1><p>Manage leadership and founding partners</p></div>
    <a href="{{ route('admin.team.create') }}" class="btn-sm btn-primary btn-lg">+ Add Member</a>
</div>
<div class="card">
    <table class="data-table">
        <thead><tr><th>Photo</th><th>Name</th><th>Role</th><th>Type</th><th>Order</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
            @forelse($members as $member)
            <tr>
                <td>@if($member->photo)<img src="{{ str_starts_with($member->photo,'img/') ? '../../'.$member->photo : asset('storage/'.$member->photo) }}" class="table-img" style="border-radius:50%;width:40px;height:40px;" alt="">@else<div style="width:40px;height:40px;border-radius:50%;background:linear-gradient(135deg,var(--gold),#b07a2a);display:flex;align-items:center;justify-content:center;color:white;font-weight:700">{{ substr($member->name,0,1) }}</div>@endif</td>
                <td><strong>{{ $member->name }}</strong></td>
                <td style="color:var(--text-light);font-size:0.85rem">{{ $member->role }}</td>
                <td><span class="badge {{ $member->type === 'leadership' ? 'badge-gold' : 'badge-unread' }}">{{ ucfirst($member->type) }}</span></td>
                <td>{{ $member->sort_order }}</td>
                <td><span class="badge {{ $member->is_active ? 'badge-active':'badge-inactive' }}">{{ $member->is_active?'Active':'Hidden' }}</span></td>
                <td>
                    <div class="action-group">
                        <a href="{{ route('admin.team.edit',$member) }}" class="btn-sm btn-outline">Edit</a>
                        <form method="POST" action="{{ route('admin.team.destroy',$member) }}" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-sm btn-danger confirm-delete">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;color:var(--text-light);padding:32px">No team members.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
