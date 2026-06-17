@extends('admin.layouts.app')
@section('title','Inquiries')
@section('page-title','Contact Inquiries')

@section('content')
<div class="page-header">
    <div><h1>Contact Inquiries</h1><p>Messages submitted through the contact form</p></div>
    <form method="POST" action="{{ route('admin.inquiries.markAllRead') }}">
        @csrf
        <button type="submit" class="btn-sm btn-outline btn-lg">Mark All Read</button>
    </form>
</div>

<div class="card">
    <table class="data-table">
        <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Service</th><th>Message</th><th>Received</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
            @forelse($inquiries as $inquiry)
            <tr>
                <td><strong>{{ $inquiry->name }}</strong></td>
                <td style="font-size:0.82rem"><a href="mailto:{{ $inquiry->email }}" style="color:var(--gold)">{{ $inquiry->email }}</a></td>
                <td style="font-size:0.82rem">{{ $inquiry->phone ?? '—' }}</td>
                <td style="font-size:0.78rem;color:var(--text-light)">{{ $inquiry->service ?? 'General' }}</td>
                <td style="max-width:200px;font-size:0.8rem;color:var(--text-light)">{{ Str::limit($inquiry->message,60) }}</td>
                <td style="font-size:0.78rem;color:var(--text-light);white-space:nowrap">{{ $inquiry->created_at->format('d M Y, h:i A') }}</td>
                <td>
                    @if(!$inquiry->is_read)
                        <span class="badge badge-unread">New</span>
                    @else
                        <span class="badge" style="background:#f8fafc;color:var(--text-light);border:1px solid var(--border)">Read</span>
                    @endif
                </td>
                <td>
                    <div class="action-group">
                        <a href="{{ route('admin.inquiries.show',$inquiry) }}" class="btn-sm btn-outline">View</a>
                        <form method="POST" action="{{ route('admin.inquiries.destroy',$inquiry) }}" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-sm btn-danger confirm-delete">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" style="text-align:center;color:var(--text-light);padding:32px">No inquiries yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
