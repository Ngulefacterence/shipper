<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') — {{ config('company.name') }}</title>
    <link rel="icon" href="{{ asset('assets/images/logo.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @stack('styles')
</head>
<body class="admin-body">
<div class="admin-shell">
    <aside class="admin-sidebar">
        <div class="admin-brand">
            <img src="{{ asset('assets/images/logo.svg') }}" alt="{{ config('company.name') }}">
            <div class="admin-brand-text">
                <span class="admin-brand-title">{{ config('company.name') }}</span>
                <span class="admin-brand-sub">Admin Operations</span>
            </div>
        </div>

        <nav class="admin-nav">
            <div class="admin-nav-label">Operations</div>
            <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.shipments.index') }}" class="admin-nav-link {{ request()->routeIs('admin.shipments.index', 'admin.shipments.show', 'admin.shipments.edit') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                <span>All Shipments</span>
            </a>

            <a href="{{ route('admin.shipments.create') }}" class="admin-nav-link {{ request()->routeIs('admin.shipments.create') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                <span>Create Shipment</span>
            </a>

            <div class="admin-nav-label">Client Feedback</div>
            <a href="{{ route('admin.reviews.index') }}" class="admin-nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                <span>Client Reviews</span>
            </a>

            <div class="admin-nav-label">Public Portal</div>
            <a href="{{ route('track-shipment') }}" target="_blank" class="admin-nav-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <span>Live Tracking Page</span>
            </a>
            <a href="{{ route('home') }}" target="_blank" class="admin-nav-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                <span>Visit Website</span>
            </a>
        </nav>

        <div class="admin-sidebar-footer">
            <div style="font-weight:700;color:#fff;margin-bottom:3px;">{{ auth()->user()->name ?? 'Admin' }}</div>
            <div style="margin-bottom:10px;opacity:.8;">Broker Authority: {{ config('company.broker_authority_date') }}</div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline btn-sm" style="width:100%;background:rgba(255,255,255,0.08);color:#fff;border-color:rgba(255,255,255,0.18);">
                    Sign Out
                </button>
            </form>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <h1 class="admin-topbar-title">@yield('page_title', 'Dashboard')</h1>
            <div class="admin-topbar-actions">
                <a href="{{ route('admin.shipments.create') }}" class="btn btn-orange btn-sm">+ New Shipment</a>
                <a href="{{ route('admin.reviews.create') }}" class="btn btn-outline btn-sm">+ Add Review</a>
            </div>
        </header>

        <main class="admin-content">
            @if (session('status'))
                <div class="alert alert-success">
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <div>
                        <strong>Please fix the following errors:</strong>
                        <ul style="margin:6px 0 0;padding-left:18px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>

