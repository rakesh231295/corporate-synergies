@extends('admin.layouts.app')
@section('title','View Inquiry')
@section('page-title','Inquiry Details')

@section('content')
<div class="page-header">
    <div><h1>Inquiry from {{ $inquiry->name }}</h1><p>{{ $inquiry->created_at->format('d M Y, h:i A') }}</p></div>
    <a href="{{ route('admin.inquiries.index') }}" class="btn-sm btn-outline btn-lg">← Back</a>
</div>
<div class="card" style="max-width:720px;">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px;">
        <div><label style="font-size:0.75rem;color:var(--text-light);font-weight:700;text-transform:uppercase;letter-spacing:0.08em">Name</label><p style="font-weight:600;margin-top:4px;">{{ $inquiry->name }}</p></div>
        <div><label style="font-size:0.75rem;color:var(--text-light);font-weight:700;text-transform:uppercase;letter-spacing:0.08em">Email</label><p style="margin-top:4px;"><a href="mailto:{{ $inquiry->email }}" style="color:var(--gold)">{{ $inquiry->email }}</a></p></div>
        <div><label style="font-size:0.75rem;color:var(--text-light);font-weight:700;text-transform:uppercase;letter-spacing:0.08em">Phone</label><p style="margin-top:4px;">{{ $inquiry->phone ?? '—' }}</p></div>
        <div><label style="font-size:0.75rem;color:var(--text-light);font-weight:700;text-transform:uppercase;letter-spacing:0.08em">Service</label><p style="margin-top:4px;">{{ $inquiry->service ?? 'General Inquiry' }}</p></div>
    </div>
    <div>
        <label style="font-size:0.75rem;color:var(--text-light);font-weight:700;text-transform:uppercase;letter-spacing:0.08em">Message</label>
        <div style="margin-top:8px;padding:16px;background:#f8fafc;border-radius:12px;line-height:1.75;font-size:0.9rem;">{{ $inquiry->message ?? 'No message provided.' }}</div>
    </div>
    <div style="margin-top:20px;display:flex;gap:12px;">
        <a href="mailto:{{ $inquiry->email }}" class="btn-sm btn-primary btn-lg">Reply via Email</a>
        <a href="{{ route('admin.inquiries.index') }}" class="btn-sm btn-outline btn-lg">Back to List</a>
    </div>
</div>
@endsection
