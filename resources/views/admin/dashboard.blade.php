@extends('admin.layouts.app')

@section('title', 'Operations Dashboard')
@section('page_title', 'Logistics Operations Overview')

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Total Shipments</div>
        <div class="stat-value">{{ $stats['total_shipments'] }}</div>
        <div class="stat-sub">Land, Air &amp; Sea freight records</div>
    </div>
    <div class="stat-card accent-orange">
        <div class="stat-label">Active In Transit</div>
        <div class="stat-value">{{ $stats['in_transit'] }}</div>
        <div class="stat-sub">Picked up, moving &amp; out for delivery</div>
    </div>
    <div class="stat-card accent-amber">
        <div class="stat-label">Pending Dispatch</div>
        <div class="stat-value">{{ $stats['pending'] }}</div>
        <div class="stat-sub">{{ $stats['on_hold'] }} currently on hold</div>
    </div>
    <div class="stat-card accent-green">
        <div class="stat-label">Delivered</div>
        <div class="stat-value">{{ $stats['delivered'] }}</div>
        <div class="stat-sub">Completed &amp; verified deliveries</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Client Reviews</div>
        <div class="stat-value">{{ $stats['approved_reviews'] }}</div>
        <div class="stat-sub">{{ $stats['pending_reviews'] }} awaiting approval</div>
    </div>
</div>

<div class="two-col-grid">
    <div class="admin-card">
        <div class="admin-card-header">
            <h2 class="admin-card-title">Recent Shipments</h2>
            <a href="{{ route('admin.shipments.index') }}" class="btn btn-outline btn-sm">View All</a>
        </div>
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Tracking #</th>
                        <th>Package &amp; Recipient</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentShipments as $shipment)
                        <tr>
                            <td>
                                <a href="{{ route('admin.shipments.show', $shipment) }}" style="font-weight:700;font-family:monospace;">
                                    {{ $shipment->tracking_number }}
                                </a>
                                <div style="font-size:11.5px;color:#64748b;">{{ $shipment->freight_mode_label }}</div>
                            </td>
                            <td>
                                <div style="font-weight:600;">{{ $shipment->item_name }}</div>
                                <div style="font-size:12px;color:#64748b;">{{ $shipment->recipient_name }} &rarr; {{ $shipment->destination }}</div>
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
                            <td colspan="4" style="text-align:center;padding:28px;color:#64748b;">
                                No shipments yet. <a href="{{ route('admin.shipments.create') }}">Create your first shipment</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card-header">
            <h2 class="admin-card-title">Recent Client Reviews</h2>
            <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline btn-sm">Manage All</a>
        </div>
        <div class="admin-card-body" style="padding:14px 20px;">
            @forelse ($recentReviews as $review)
                <div style="padding:12px 0;border-bottom:1px solid #f1f5f9;">
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:4px;">
                        <strong style="font-size:14px;">{{ $review->client_name }}</strong>
                        <span class="badge badge-{{ $review->status }}">{{ $review->status_label }}</span>
                    </div>
                    <div style="color:#f59e0b;font-size:13px;margin-bottom:4px;">
                        {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                        <span style="color:#64748b;font-size:11.5px;margin-left:6px;">{{ $review->package_type }}</span>
                    </div>
                    <p style="margin:0;font-size:12.5px;color:#475569;">{{ \Illuminate\Support\Str::limit($review->content, 110) }}</p>
                </div>
            @empty
                <p style="color:#64748b;text-align:center;">No reviews added yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

