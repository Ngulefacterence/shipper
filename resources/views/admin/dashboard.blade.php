@extends('admin.layouts.app')

@section('title', 'Operations Dashboard')
@section('page_title', 'Logistics Operations Overview')

@section('content')
<div class="dash-hero">
    <div style="position:relative;z-index:2;">
        <div class="dash-hero-kicker"><span class="live-dot"></span> Live Tracking System Online</div>
        <h2>Welcome back, {{ auth()->user()->name ?? 'Admin' }}</h2>
        <p>Monitor worldwide Land, Air &amp; Sea shipments, update live tracking milestones, generate official photo receipts, and manage verified client testimonials.</p>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;position:relative;z-index:2;">
        <a href="{{ route('admin.shipments.create') }}" class="btn btn-orange">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Create Shipment
        </a>
        <a href="{{ route('admin.reviews.create') }}" class="btn" style="background:rgba(255,255,255,0.12);color:#fff;border:1px solid rgba(255,255,255,0.22);">
            + Add Client Review
        </a>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
            </div>
            <span class="stat-pill">All Modes</span>
        </div>
        <div class="stat-label">Total Shipments</div>
        <div class="stat-value">{{ $stats['total_shipments'] }}</div>
        <div class="stat-sub">Registered global freight records</div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-icon orange">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13" rx="2"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
            </div>
            <span class="stat-pill orange">Active</span>
        </div>
        <div class="stat-label">Active In Transit</div>
        <div class="stat-value">{{ $stats['in_transit'] }}</div>
        <div class="stat-sub">Moving across land, air &amp; sea hubs</div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-icon amber">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <span class="stat-pill">{{ $stats['on_hold'] }} on hold</span>
        </div>
        <div class="stat-label">Pending Dispatch</div>
        <div class="stat-value">{{ $stats['pending'] }}</div>
        <div class="stat-sub">Awaiting pickup or hub clearance</div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-icon green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </div>
            <span class="stat-pill up">Verified</span>
        </div>
        <div class="stat-label">Delivered</div>
        <div class="stat-value">{{ $stats['delivered'] }}</div>
        <div class="stat-sub">Safely completed deliveries</div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-icon purple">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
            </div>
            <span class="stat-pill">{{ $stats['pending_reviews'] }} pending</span>
        </div>
        <div class="stat-label">Live Reviews</div>
        <div class="stat-value">{{ $stats['approved_reviews'] }}</div>
        <div class="stat-sub">Published client testimonials</div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></svg>
            </div>
            <span class="stat-pill">{{ $stats['total_drivers'] ?? 0 }} drivers</span>
        </div>
        <div class="stat-label">Fleet Vehicles</div>
        <div class="stat-value">{{ $stats['total_vehicles'] ?? 0 }}</div>
        <div class="stat-sub">Active assigned transport units</div>
    </div>
</div>

<div class="two-col-grid">
    <div class="admin-card">
        <div class="admin-card-header">
            <div>
                <h2 class="admin-card-title">Recent Shipments</h2>
                <div class="admin-card-sub">Latest packages registered in the tracking portal</div>
            </div>
            <a href="{{ route('admin.shipments.index') }}" class="btn btn-outline btn-sm">View All Shipments &rarr;</a>
        </div>
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Shipment</th>
                        <th>Client &amp; Route</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentShipments as $shipment)
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:12px;">
                                    @if ($shipment->image_url)
                                        <img src="{{ $shipment->image_url }}" alt="{{ $shipment->item_name }}" class="ship-thumb">
                                    @else
                                        <div class="ship-thumb" style="display:flex;align-items:center;justify-content:center;font-weight:800;font-size:11px;color:#0f3c69;background:#eff6ff;">
                                            {{ strtoupper(substr($shipment->freight_mode, 0, 3)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <a href="{{ route('admin.shipments.show', $shipment) }}" style="font-weight:800;font-family:monospace;font-size:13.5px;color:#091f38;">
                                            {{ $shipment->tracking_number }}
                                        </a>
                                        <div style="font-size:12.5px;font-weight:600;color:#334155;">{{ \Illuminate\Support\Str::limit($shipment->item_name, 34) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div style="font-weight:700;font-size:13px;">{{ $shipment->recipient_name }}</div>
                                <div style="font-size:12px;color:#64748b;">{{ $shipment->origin }} &rarr; {{ $shipment->destination }}</div>
                            </td>
                            <td>
                                <span class="badge badge-{{ $shipment->status }}">{{ $shipment->status_label }}</span>
                            </td>
                            <td>
                                <div style="display:flex;gap:6px;">
                                    <a href="{{ route('admin.shipments.show', $shipment) }}" class="btn btn-outline btn-sm">Manage</a>
                                    <a href="{{ route('admin.shipments.receipt', $shipment) }}" target="_blank" class="btn btn-primary btn-sm">Receipt</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center;padding:34px;color:#64748b;">
                                No shipments registered yet. <a href="{{ route('admin.shipments.create') }}" style="font-weight:700;">Create your first shipment</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        @php
            $modeTotal = max(1, array_sum($modes));
        @endphp
        <div class="admin-card">
            <div class="admin-card-header">
                <div>
                    <h2 class="admin-card-title">Freight Mode Distribution</h2>
                    <div class="admin-card-sub">Active split across Land, Air &amp; Sea</div>
                </div>
            </div>
            <div class="admin-card-body">
                <div class="mode-bar-row">
                    <div class="mode-bar-head">
                        <span>Land Freight</span>
                        <span>{{ $modes['land'] }} ({{ round(($modes['land'] / $modeTotal) * 100) }}%)</span>
                    </div>
                    <div class="mode-bar-track">
                        <div class="mode-bar-fill" style="width:{{ round(($modes['land'] / $modeTotal) * 100) }}%;"></div>
                    </div>
                </div>
                <div class="mode-bar-row">
                    <div class="mode-bar-head">
                        <span>Air Freight</span>
                        <span>{{ $modes['air'] }} ({{ round(($modes['air'] / $modeTotal) * 100) }}%)</span>
                    </div>
                    <div class="mode-bar-track">
                        <div class="mode-bar-fill air" style="width:{{ round(($modes['air'] / $modeTotal) * 100) }}%;"></div>
                    </div>
                </div>
                <div class="mode-bar-row">
                    <div class="mode-bar-head">
                        <span>Sea Freight</span>
                        <span>{{ $modes['sea'] }} ({{ round(($modes['sea'] / $modeTotal) * 100) }}%)</span>
                    </div>
                    <div class="mode-bar-track">
                        <div class="mode-bar-fill sea" style="width:{{ round(($modes['sea'] / $modeTotal) * 100) }}%;"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="admin-card">
            <div class="admin-card-header">
                <div>
                    <h2 class="admin-card-title">Client Reviews Queue</h2>
                    <div class="admin-card-sub">Approve or manage client testimonials</div>
                </div>
                <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline btn-sm">All Reviews</a>
            </div>
            <div class="admin-card-body" style="padding:14px 20px;">
                @forelse ($recentReviews as $review)
                    <div style="padding:12px 0;border-bottom:1px solid #f1f5f9;">
                        <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:4px;">
                            <strong style="font-size:13.5px;color:#091f38;">{{ $review->client_name }}</strong>
                            <span class="badge badge-{{ $review->status }}">{{ $review->status_label }}</span>
                        </div>
                        <div style="color:#f59e0b;font-size:13px;margin-bottom:4px;">
                            {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                            <span style="color:#64748b;font-size:11.5px;margin-left:6px;">{{ $review->package_type }}</span>
                        </div>
                        <p style="margin:0 0 8px;font-size:12.5px;color:#475569;">{{ \Illuminate\Support\Str::limit($review->content, 105) }}</p>
                        @if ($review->status !== 'approved')
                            <form method="POST" action="{{ route('admin.reviews.status', $review) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="approved">
                                <button type="submit" class="btn btn-success btn-sm">Approve &amp; Publish</button>
                            </form>
                        @endif
                    </div>
                @empty
                    <p style="color:#64748b;text-align:center;margin:12px 0;">No reviews added yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
