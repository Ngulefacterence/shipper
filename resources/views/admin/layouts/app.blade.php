<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') — {{ config('company.name') }}</title>
    <link rel="icon" href="{{ asset('assets/images/logo.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @stack('styles')
</head>
<body class="admin-body">
@php
    $navShipmentCount = \App\Models\Shipment::count();
    $navVehicleCount = \App\Models\Vehicle::count();
    $navDriverCount = \App\Models\Driver::count();
    $navPendingReviews = \App\Models\Review::where('status', 'pending')->count();
    $userName = auth()->user()->name ?? 'Admin';
    $initials = collect(explode(' ', $userName))->map(fn ($p) => strtoupper(substr($p, 0, 1)))->take(2)->implode('');
@endphp

<div class="sidebar-backdrop" id="sidebar-backdrop"></div>

<div class="admin-shell">
    <aside class="admin-sidebar" id="admin-sidebar">
        <div class="admin-brand">
            <div class="admin-brand-mark">
                <img src="{{ asset('assets/images/logo.svg') }}" alt="{{ config('company.name') }}">
            </div>
            <div class="admin-brand-text">
                <span class="admin-brand-title">{{ config('company.name') }}</span>
                <span class="admin-brand-sub">Command Center</span>
            </div>
        </div>

        <nav class="admin-nav">
            <div class="admin-nav-label">Overview</div>
            <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="admin-nav-link-left">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></svg>
                    <span>Dashboard</span>
                </span>
            </a>

            <div class="admin-nav-label">Freight &amp; Tracking</div>
            <a href="{{ route('admin.shipments.index') }}" class="admin-nav-link {{ request()->routeIs('admin.shipments.index', 'admin.shipments.show', 'admin.shipments.edit') ? 'active' : '' }}">
                <span class="admin-nav-link-left">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                    <span>All Shipments</span>
                </span>
                <span class="nav-count">{{ $navShipmentCount }}</span>
            </a>

            <a href="{{ route('admin.shipments.create') }}" class="admin-nav-link {{ request()->routeIs('admin.shipments.create') ? 'active' : '' }}">
                <span class="admin-nav-link-left">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                    <span>New Shipment</span>
                </span>
            </a>

            <div class="admin-nav-label">Fleet &amp; Dispatch</div>
            <a href="{{ route('admin.vehicles.index') }}" class="admin-nav-link {{ request()->routeIs('admin.vehicles.*') ? 'active' : '' }}">
                <span class="admin-nav-link-left">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></svg>
                    <span>Vehicle Fleet</span>
                </span>
                <span class="nav-count">{{ $navVehicleCount }}</span>
            </a>
            <a href="{{ route('admin.drivers.index') }}" class="admin-nav-link {{ request()->routeIs('admin.drivers.*') ? 'active' : '' }}">
                <span class="admin-nav-link-left">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    <span>Drivers &amp; Handlers</span>
                </span>
                <span class="nav-count">{{ $navDriverCount }}</span>
            </a>

            <div class="admin-nav-label">Reputation</div>
            <a href="{{ route('admin.reviews.index') }}" class="admin-nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                <span class="admin-nav-link-left">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    <span>Client Reviews</span>
                </span>
                @if ($navPendingReviews > 0)
                    <span class="nav-count" style="background:rgba(255,140,32,0.28);color:#ffd0a1;">{{ $navPendingReviews }} new</span>
                @endif
            </a>

            <div class="admin-nav-label">Public Site</div>
            <a href="{{ route('track-shipment') }}" target="_blank" class="admin-nav-link">
                <span class="admin-nav-link-left">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <span>Live Tracking Portal</span>
                </span>
            </a>
            <a href="{{ route('home') }}" target="_blank" class="admin-nav-link">
                <span class="admin-nav-link-left">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                    <span>Visit Website</span>
                </span>
            </a>
        </nav>

        <div class="admin-sidebar-footer">
            <div class="sidebar-profile-card">
                <div class="sidebar-profile-row">
                    <div class="sidebar-avatar">{{ $initials }}</div>
                    <div style="min-width:0;">
                        <div style="font-weight:700;color:#fff;font-size:13px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $userName }}</div>
                        <div style="font-size:11px;color:#94a3b8;">Administrator</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm" style="width:100%;background:rgba(255,255,255,0.08);color:#e2e8f0;border:1px solid rgba(255,255,255,0.12);">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                        Sign Out
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <div class="topbar-left">
                <button type="button" class="mobile-menu-btn" id="mobile-menu-btn" aria-label="Toggle Menu">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                </button>
                <div>
                    <h1 class="admin-topbar-title">@yield('page_title', 'Dashboard')</h1>
                    <div class="topbar-breadcrumb">{{ config('company.legal_name') }} &bull; USDOT {{ config('company.usdot_registration_date') }}</div>
                </div>
            </div>

            <div class="admin-topbar-actions">
                <form method="GET" action="{{ route('admin.shipments.index') }}" class="topbar-search">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Quick search tracking # or client...">
                </form>
                <a href="{{ route('admin.shipments.create') }}" class="btn btn-orange btn-sm">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    New Shipment
                </a>
            </div>
        </header>

        <main class="admin-content">
            @if (session('status'))
                <div class="alert alert-success">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" style="align-items:flex-start;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" style="margin-top:2px;flex-shrink:0;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <div>
                        <strong>Please review the following:</strong>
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

<script>
(function () {
    var btn = document.getElementById('mobile-menu-btn');
    var sidebar = document.getElementById('admin-sidebar');
    var backdrop = document.getElementById('sidebar-backdrop');
    function toggle(open) {
        sidebar.classList.toggle('is-open', open);
        backdrop.classList.toggle('is-open', open);
    }
    btn?.addEventListener('click', function () { toggle(!sidebar.classList.contains('is-open')); });
    backdrop?.addEventListener('click', function () { toggle(false); });
})();
</script>
@stack('scripts')
</body>
</html>
