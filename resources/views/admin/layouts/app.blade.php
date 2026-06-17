<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — Corporate Synergies</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Summernote -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.css">
    <style>
        :root {
            --navy: #0c1e36;
            --navy-mid: #152e4d;
            --navy-deep: #070f1c;
            --gold: #c8943e;
            --gold-light: #ddb96c;
            --gold-soft: #f0dbb8;
            --cream: #faf7f2;
            --white: #ffffff;
            --text: #1e2d3d;
            --text-light: #5a6e7e;
            --border: rgba(12,30,54,0.12);
            --sidebar-w: 260px;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background: #f1f4f8; color: var(--text); display: flex; min-height: 100vh; }

        /* ── Sidebar ── */
        .sidebar {
            position: fixed; top: 0; left: 0; width: var(--sidebar-w);
            height: 100vh; background: var(--navy-deep);
            border-right: 1px solid rgba(200,148,62,0.12);
            display: flex; flex-direction: column; z-index: 200;
            overflow-y: auto; transition: transform 0.3s;
        }
        .sidebar-brand {
            padding: 24px 20px; border-bottom: 1px solid rgba(255,255,255,0.06);
            display: flex; align-items: center; gap: 12px;
        }
        .sidebar-brand img { height: 36px; filter: brightness(0) invert(1); }
        .sidebar-brand-text { color: var(--gold-soft); font-size: 0.8rem; font-weight: 600; letter-spacing: 0.05em; text-transform: uppercase; }
        .sidebar-nav { flex: 1; padding: 16px 0; }
        .sidebar-section { padding: 8px 20px 4px; color: rgba(255,255,255,0.3); font-size: 0.68rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; }
        .sidebar-link {
            display: flex; align-items: center; gap: 12px;
            padding: 11px 20px; color: rgba(255,255,255,0.62);
            font-size: 0.875rem; font-weight: 500;
            text-decoration: none; transition: all 0.2s; border-left: 3px solid transparent;
        }
        .sidebar-link:hover, .sidebar-link.active {
            color: var(--white); background: rgba(200,148,62,0.1);
            border-left-color: var(--gold);
        }
        .sidebar-link svg { width: 18px; height: 18px; flex-shrink: 0; opacity: 0.7; }
        .sidebar-link:hover svg, .sidebar-link.active svg { opacity: 1; }
        .sidebar-badge {
            margin-left: auto; min-width: 20px; height: 20px; padding: 0 6px;
            background: #e53e3e; color: white; border-radius: 10px;
            font-size: 0.68rem; font-weight: 700; display: flex; align-items: center; justify-content: center;
        }
        .sidebar-footer { padding: 16px 20px; border-top: 1px solid rgba(255,255,255,0.06); }
        .sidebar-user { display: flex; align-items: center; gap: 10px; }
        .sidebar-user-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: linear-gradient(135deg, var(--gold), #b07a2a);
            display: flex; align-items: center; justify-content: center;
            color: white; font-weight: 700; font-size: 0.9rem; flex-shrink: 0;
        }
        .sidebar-user-info strong { display: block; color: white; font-size: 0.82rem; }
        .sidebar-user-info span { color: rgba(255,255,255,0.4); font-size: 0.72rem; }
        .sidebar-logout {
            display: flex; align-items: center; gap: 8px; margin-top: 12px;
            padding: 8px 12px; border-radius: 8px; background: rgba(255,255,255,0.04);
            color: rgba(255,255,255,0.5); font-size: 0.8rem; font-weight: 500;
            text-decoration: none; border: 1px solid rgba(255,255,255,0.06);
            transition: all 0.2s; cursor: pointer;
            width: 100%; justify-content: center;
        }
        .sidebar-logout:hover { background: rgba(229,62,62,0.15); color: #fc8181; border-color: rgba(229,62,62,0.3); }

        /* ── Main ── */
        .main-wrap { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; min-height: 100vh; }
        .topbar {
            position: sticky; top: 0; z-index: 100;
            background: white; border-bottom: 1px solid var(--border);
            padding: 0 28px; height: 64px;
            display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        }
        .topbar-title { font-size: 1.05rem; font-weight: 600; color: var(--navy); }
        .topbar-right { display: flex; align-items: center; gap: 16px; }
        .topbar-site-link {
            display: flex; align-items: center; gap: 6px;
            padding: 7px 16px; border-radius: 8px;
            background: rgba(200,148,62,0.08); color: var(--gold);
            font-size: 0.8rem; font-weight: 600; text-decoration: none;
            border: 1px solid rgba(200,148,62,0.2); transition: all 0.2s;
        }
        .topbar-site-link:hover { background: rgba(200,148,62,0.15); }

        .page-content { padding: 28px; flex: 1; }

        /* ── Alert ── */
        .alert {
            padding: 14px 18px; border-radius: 10px; margin-bottom: 20px;
            display: flex; align-items: center; gap: 10px; font-size: 0.9rem; font-weight: 500;
        }
        .alert-success { background: #f0fff4; color: #276749; border: 1px solid #9ae6b4; }
        .alert-error   { background: #fff5f5; color: #9b2c2c; border: 1px solid #feb2b2; }

        /* ── Cards ── */
        .card {
            background: white; border-radius: 16px; padding: 24px;
            border: 1px solid var(--border); box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        }
        .card-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 20px; padding-bottom: 16px;
            border-bottom: 1px solid var(--border);
        }
        .card-title { font-size: 1rem; font-weight: 600; color: var(--navy); }

        /* ── Stat Cards ── */
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 28px; }
        .stat-card {
            background: white; border-radius: 16px; padding: 22px;
            border: 1px solid var(--border); display: flex; align-items: center; gap: 18px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        }
        .stat-card-icon {
            width: 52px; height: 52px; border-radius: 14px; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
        }
        .stat-card-icon.gold { background: rgba(200,148,62,0.12); color: var(--gold); }
        .stat-card-icon.navy { background: rgba(12,30,54,0.08); color: var(--navy); }
        .stat-card-icon.green { background: rgba(39,103,73,0.1); color: #276749; }
        .stat-card-icon.red   { background: rgba(229,62,62,0.1); color: #c53030; }
        .stat-card-num  { font-size: 1.8rem; font-weight: 700; color: var(--navy); line-height: 1; }
        .stat-card-label { color: var(--text-light); font-size: 0.8rem; margin-top: 4px; }

        /* ── Tables ── */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table th {
            text-align: left; padding: 10px 14px;
            background: #f8fafc; color: var(--text-light);
            font-size: 0.75rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase;
            border-bottom: 1px solid var(--border);
        }
        .data-table td { padding: 12px 14px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; font-size: 0.875rem; }
        .data-table tr:last-child td { border-bottom: none; }
        .data-table tr:hover td { background: #fafbfd; }
        .table-img { width: 48px; height: 40px; object-fit: cover; border-radius: 8px; }
        .badge {
            display: inline-flex; align-items: center; padding: 3px 10px;
            border-radius: 20px; font-size: 0.72rem; font-weight: 600;
        }
        .badge-active { background: #f0fff4; color: #276749; border: 1px solid #9ae6b4; }
        .badge-inactive { background: #fff5f5; color: #9b2c2c; border: 1px solid #feb2b2; }
        .badge-gold { background: rgba(200,148,62,0.1); color: var(--gold); border: 1px solid rgba(200,148,62,0.3); }
        .badge-unread { background: #ebf8ff; color: #2b6cb0; border: 1px solid #90cdf4; }

        /* ── Action Buttons ── */
        .btn-sm {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 6px 12px; border-radius: 8px; font-size: 0.78rem; font-weight: 600;
            text-decoration: none; border: none; cursor: pointer; transition: all 0.2s;
        }
        .btn-primary { background: linear-gradient(135deg, var(--gold), #b07a2a); color: white; }
        .btn-primary:hover { filter: brightness(1.1); }
        .btn-outline { background: transparent; color: var(--navy); border: 1px solid var(--border); }
        .btn-outline:hover { background: #f8fafc; }
        .btn-danger { background: #fff5f5; color: #c53030; border: 1px solid #feb2b2; }
        .btn-danger:hover { background: #fed7d7; }
        .btn-lg {
            padding: 10px 24px; border-radius: 10px; font-size: 0.9rem; font-weight: 600;
            display: inline-flex; align-items: center; gap: 8px;
            text-decoration: none; border: none; cursor: pointer; transition: all 0.2s;
        }
        .action-group { display: flex; gap: 8px; flex-wrap: wrap; }

        /* ── Forms ── */
        .form-grid { display: grid; gap: 20px; }
        .form-grid-2 { grid-template-columns: 1fr 1fr; }
        .form-grid-3 { grid-template-columns: 1fr 1fr 1fr; }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-group.full { grid-column: 1 / -1; }
        label { font-size: 0.8rem; font-weight: 600; color: var(--text); }
        input[type="text"], input[type="email"], input[type="url"],
        input[type="number"], input[type="date"], select, textarea {
            padding: 10px 14px; border: 1px solid var(--border); border-radius: 10px;
            font-family: 'Poppins', sans-serif; font-size: 0.875rem; color: var(--text);
            background: #fdfdfd; outline: none; transition: border-color 0.2s;
            width: 100%;
        }
        input:focus, select:focus, textarea:focus { border-color: var(--gold); box-shadow: 0 0 0 3px rgba(200,148,62,0.1); }
        textarea { resize: vertical; min-height: 90px; }
        .form-help { font-size: 0.75rem; color: var(--text-light); margin-top: 2px; }
        .form-check { display: flex; align-items: center; gap: 8px; }
        .form-check input[type="checkbox"] { width: auto; }

        .current-img { margin-top: 8px; }
        .current-img img { max-width: 120px; max-height: 80px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border); }

        .section-divider {
            margin: 28px 0 20px; padding-bottom: 10px;
            border-bottom: 2px solid var(--border);
            font-size: 0.95rem; font-weight: 700; color: var(--navy);
            display: flex; align-items: center; gap: 10px;
        }
        .section-divider-badge {
            background: rgba(200,148,62,0.12); color: var(--gold);
            padding: 2px 10px; border-radius: 20px; font-size: 0.72rem; font-weight: 700;
        }

        /* ── Page Header ── */
        .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; }
        .page-header h1 { font-size: 1.35rem; font-weight: 700; color: var(--navy); }
        .page-header p { color: var(--text-light); font-size: 0.85rem; margin-top: 3px; }

        /* ── Summernote overrides ── */
        .note-editor.note-frame { border: 1px solid var(--border); border-radius: 10px; overflow: hidden; }
        .note-editor.note-frame .note-toolbar { background: #f8fafc; border-bottom: 1px solid var(--border); }
        .note-editor.note-frame .note-editable { min-height: 200px; padding: 16px; font-family: 'Poppins', sans-serif; }

        /* mobile */
        @media (max-width: 900px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-wrap { margin-left: 0; }
            .stats-grid { grid-template-columns: 1fr 1fr; }
            .form-grid-2, .form-grid-3 { grid-template-columns: 1fr; }
        }
    </style>
    @stack('styles')
</head>
<body>
<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <img src="{{ asset('../../img/Mohit-Logo-2-300x86.png') }}" alt="Logo">
    </div>
    <nav class="sidebar-nav">
        <div class="sidebar-section">Main</div>
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
            Dashboard
        </a>

        <div class="sidebar-section">Content</div>
        <a href="{{ route('admin.blogs.index') }}" class="sidebar-link {{ request()->routeIs('admin.blogs*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
            Blog & Insights
        </a>
        <a href="{{ route('admin.blog-categories.index') }}" class="sidebar-link {{ request()->routeIs('admin.blog-categories*') ? 'active' : '' }}" style="padding-left:36px;font-size:0.82rem">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
            Categories
        </a>
        <a href="{{ route('admin.team.index') }}" class="sidebar-link {{ request()->routeIs('admin.team*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            Team Members
        </a>
        <a href="{{ route('admin.gallery.index') }}" class="sidebar-link {{ request()->routeIs('admin.gallery*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
            Gallery
        </a>

        <div class="sidebar-section">Manage</div>
        <a href="{{ route('admin.inquiries.index') }}" class="sidebar-link {{ request()->routeIs('admin.inquiries*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            Inquiries
            @php $unread = \App\Models\ContactInquiry::unread()->count(); @endphp
            @if($unread > 0)<span class="sidebar-badge">{{ $unread }}</span>@endif
        </a>
        <a href="{{ route('admin.settings.index') }}" class="sidebar-link {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
            Site Settings
        </a>
    </nav>
    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-user-avatar">{{ substr(auth()->user()->name, 0, 1) }}</div>
            <div class="sidebar-user-info">
                <strong>{{ auth()->user()->name }}</strong>
                <span>Administrator</span>
            </div>
        </div>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="sidebar-logout">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Logout
            </button>
        </form>
    </div>
</aside>

<!-- Main -->
<div class="main-wrap">
    <div class="topbar">
        <span class="topbar-title">@yield('page-title', 'Dashboard')</span>
        <div class="topbar-right">
            <a href="http://localhost/corporate/" target="_blank" class="topbar-site-link">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                View Website
            </a>
        </div>
    </div>
    <div class="page-content">
        @if(session('success'))
            <div class="alert alert-success">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                {{ session('error') }}
            </div>
        @endif
        @yield('content')
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.js"></script>
<script>
    // Init Summernote on all .summernote textareas
    $(document).ready(function () {
        $('.summernote').summernote({
            height: 280,
            toolbar: [
                ['style',   ['style']],
                ['font',    ['bold', 'underline', 'clear']],
                ['color',   ['color']],
                ['para',    ['ul', 'ol', 'paragraph']],
                ['table',   ['table']],
                ['insert',  ['link', 'hr']],
                ['view',    ['fullscreen', 'codeview', 'help']]
            ],
            placeholder: 'Write content here...',
        });

        // Delete confirm
        document.querySelectorAll('.confirm-delete').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                if (!confirm('Are you sure you want to delete this? This cannot be undone.')) {
                    e.preventDefault();
                }
            });
        });
    });
</script>
@stack('scripts')
</body>
</html>
