@extends('admin.layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="page-header">
    <div>
        <h1>Welcome back, {{ auth()->user()->name }}</h1>
        <p>Here's a quick overview of your website content</p>
    </div>
</div>

<div class="stats-grid" style="grid-template-columns:repeat(4,1fr);gap:20px;">
    <div class="stat-card">
        <div class="stat-card-icon navy">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
        </div>
        <div>
            <div class="stat-card-num">{{ $stats['blogs'] }}</div>
            <div class="stat-card-label">Blog Posts</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon green">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
        </div>
        <div>
            <div class="stat-card-num">{{ $stats['team'] }}</div>
            <div class="stat-card-label">Team Members</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon gold">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
        </div>
        <div>
            <div class="stat-card-num">{{ $stats['gallery'] }}</div>
            <div class="stat-card-label">Gallery Items</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon red">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
        </div>
        <div>
            <div class="stat-card-num">{{ $stats['inquiries'] }}</div>
            <div class="stat-card-label">New Inquiries</div>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-top:28px;">
    <div class="card">
        <div class="card-header">
            <span class="card-title">Recent Inquiries</span>
            <a href="{{ route('admin.inquiries.index') }}" class="btn-sm btn-outline">View All</a>
        </div>
        @forelse($recentInquiries as $inquiry)
        <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 0;border-bottom:1px solid #f1f5f9;">
            <div>
                <strong style="font-size:0.875rem;color:var(--navy)">{{ $inquiry->name }}</strong>
                <div style="color:var(--text-light);font-size:0.78rem">{{ $inquiry->email }} · {{ $inquiry->service ?? 'General' }}</div>
            </div>
            <div style="display:flex;align-items:center;gap:8px;">
                @if(!$inquiry->is_read)<span class="badge badge-unread">New</span>@endif
                <span style="color:var(--text-light);font-size:0.75rem">{{ $inquiry->created_at->diffForHumans() }}</span>
            </div>
        </div>
        @empty
        <p style="color:var(--text-light);font-size:0.875rem;padding:16px 0;">No inquiries yet.</p>
        @endforelse
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-title">Recent Blog Posts</span>
            <a href="{{ route('admin.blogs.create') }}" class="btn-sm btn-primary">+ New Post</a>
        </div>
        @forelse($recentBlogs as $blog)
        <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 0;border-bottom:1px solid #f1f5f9;">
            <div>
                <strong style="font-size:0.875rem;color:var(--navy)">{{ Str::limit($blog->title, 45) }}</strong>
                <div style="color:var(--text-light);font-size:0.78rem">{{ $blog->category }}</div>
            </div>
            <span class="badge {{ $blog->is_active ? 'badge-active' : 'badge-inactive' }}">
                {{ $blog->is_active ? 'Active' : 'Draft' }}
            </span>
        </div>
        @empty
        <p style="color:var(--text-light);font-size:0.875rem;padding:16px 0;">No blog posts yet.</p>
        @endforelse
    </div>
</div>

<div class="card" style="margin-top:24px;">
    <div class="card-header"><span class="card-title">Quick Actions</span></div>
    <div style="display:flex;flex-wrap:wrap;gap:12px;">
        <a href="{{ route('admin.blogs.create') }}" class="btn-sm btn-primary btn-lg">+ New Blog Post</a>
        <a href="{{ route('admin.team.create') }}" class="btn-sm btn-primary btn-lg">+ Add Team Member</a>
        <a href="{{ route('admin.gallery.create') }}" class="btn-sm btn-outline btn-lg">+ Add Gallery Photo</a>
        <a href="{{ route('admin.settings.index') }}" class="btn-sm btn-outline btn-lg">⚙ Site Settings</a>
        <a href="{{ route('admin.inquiries.index') }}" class="btn-sm btn-outline btn-lg">✉ View Inquiries</a>
    </div>
</div>
@endsection
