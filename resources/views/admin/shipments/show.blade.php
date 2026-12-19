@extends('admin.layouts.app')

@section('title', 'Shipment '.$shipment->tracking_number)
@section('page_title', 'Shipment: '.$shipment->tracking_number)

@section('content')
<div class="dash-hero" style="padding:22px 28px;margin-bottom:22px;">
    <div style="position:relative;z-index:2;">
        <div class="dash-hero-kicker"><span class="live-dot"></span> {{ $shipment->freight_mode_label }} &bull; {{ $shipment->package_category }}</div>
        <h2 style="font-family:monospace;letter-spacing:1.2px;margin-bottom:4px;">{{ $shipment->tracking_number }}</h2>
        <p>{{ $shipment->item_name }} &mdash; {{ $shipment->origin }} &rarr; {{ $shipment->destination }}</p>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;position:relative;z-index:2;">
        <a href="{{ route('admin.shipments.index') }}" class="btn btn-sm" style="background:rgba(255,255,255,0.12);color:#fff;border:1px solid rgba(255,255,255,0.2);">&larr; All Shipments</a>
        <a href="{{ route('admin.shipments.edit', $shipment) }}" class="btn btn-sm" style="background:rgba(255,255,255,0.12);color:#fff;border:1px solid rgba(255,255,255,0.2);">Edit Details</a>
        <a href="{{ route('admin.shipments.receipt', $shipment) }}" target="_blank" class="btn btn-primary btn-sm" style="border:1px solid rgba(255,255,255,0.25);">Print Receipt</a>
        <a href="{{ route('track-shipment', ['code' => $shipment->tracking_number]) }}" target="_blank" class="btn btn-orange btn-sm">Live Tracking &rarr;</a>
    </div>
</div>

<div class="two-col-grid">
    <div>
        <div class="admin-card">
            <div class="admin-card-header">
                <h2 class="admin-card-title">Shipment Overview</h2>
                <span class="badge badge-{{ $shipment->status }}">{{ $shipment->status_label }}</span>
            </div>
            <div class="admin-card-body">
                @if ($shipment->image_url)
                    <div style="margin-bottom:18px;">
                        <img src="{{ $shipment->image_url }}" alt="{{ $shipment->item_name }}" class="ship-photo-large">
                    </div>
                @endif

                <div class="form-grid">
                    <div>
                        <div class="stat-label">Tracking Number</div>
                        <div style="font-family:monospace;font-size:18px;font-weight:800;color:#091f38;">{{ $shipment->tracking_number }}</div>
                    </div>
                    <div>
                        <div class="stat-label">Freight Mode</div>
                        <div style="font-weight:700;">{{ $shipment->freight_mode_label }}</div>
                    </div>
                    <div>
                        <div class="stat-label">Package / Product</div>
                        <div style="font-weight:700;">{{ $shipment->item_name }}</div>
                        <div style="font-size:12px;color:#64748b;">{{ $shipment->package_category }} &bull; Qty: {{ $shipment->quantity }}</div>
                    </div>
                    <div>
                        <div class="stat-label">Weight &amp; Dimensions</div>
                        <div>{{ $shipment->weight ?: 'N/A' }} &bull; {{ $shipment->dimensions ?: 'N/A' }}</div>
                    </div>
                    <div>
                        <div class="stat-label">Shipper / Origin</div>
                        <div style="font-weight:600;">{{ $shipment->sender_name }}</div>
                        <div style="font-size:12.5px;color:#475569;">{{ $shipment->origin }}</div>
                    </div>
                    <div>
                        <div class="stat-label">Client / Destination</div>
                        <div style="font-weight:600;">{{ $shipment->recipient_name }}</div>
                        <div style="font-size:12.5px;color:#475569;">{{ $shipment->destination }}</div>
                        <div style="font-size:12px;color:#64748b;">{{ $shipment->recipient_email }} {{ $shipment->recipient_phone ? '• '.$shipment->recipient_phone : '' }}</div>
                    </div>
                    <div>
                        <div class="stat-label">Current Location</div>
                        <div style="font-weight:600;">{{ $shipment->current_location ?: $shipment->origin }}</div>
                    </div>
                    <div>
                        <div class="stat-label">Estimated Delivery</div>
                        <div style="font-weight:600;">{{ $shipment->estimated_delivery_date?->format('F j, Y') ?? 'TBD' }}</div>
                    </div>
                </div>

                @if ($shipment->refundable_fee_amount || $shipment->refundable_fee_status !== 'none')
                    <div style="margin-top:18px;padding:14px 16px;background:#fff7ed;border:1px solid #fed7aa;border-radius:10px;">
                        <div style="font-weight:800;font-size:13px;color:#9a3412;">
                            Refundable Security / Clearance Fee:
                            @if ($shipment->refundable_fee_amount)
                                ${{ number_format((float) $shipment->refundable_fee_amount, 2) }}
                            @endif
                            — {{ $shipment->refundable_fee_status_label }}
                        </div>
                        @if ($shipment->refundable_fee_note)
                            <div style="font-size:12.5px;color:#7c2d12;margin-top:4px;">{{ $shipment->refundable_fee_note }}</div>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <div class="admin-card">
            <div class="admin-card-header">
                <h2 class="admin-card-title">Dynamic Client Email Notification (Ready to Copy / Send)</h2>
                <button type="button" class="btn btn-orange btn-sm" id="copy-email-btn">Copy Email Message</button>
            </div>
            <div class="admin-card-body">
                <p style="margin:0 0 12px;font-size:12.5px;color:#64748b;">
                    Automated SMTP sending is currently commented out in <code>ShipmentController@store</code> as requested. You can copy this dynamically generated message below and send it directly to <strong>{{ $shipment->recipient_email }}</strong>.
                </p>
                <div class="email-preview-box" id="client-email-body">{{ $shipment->formatted_email_body }}</div>
            </div>
        </div>
    </div>

    <div>
        <div class="admin-card">
            <div class="admin-card-header">
                <h2 class="admin-card-title">Map Location Visibility</h2>
                <span class="badge {{ $shipment->show_other_locations ? 'badge-approved' : 'badge-mode' }}">
                    {{ $shipment->show_other_locations ? 'All Locations Shown' : 'Current Location Only' }}
                </span>
            </div>
            <div class="admin-card-body">
                <p style="margin:0 0 14px;font-size:13px;color:#475569;line-height:1.55;">
                    @if ($shipment->show_other_locations)
                        Customers tracking <strong>{{ $shipment->tracking_number }}</strong> can view the <strong>Current Location</strong>, <strong>Full Route</strong>, <strong>Origin</strong>, <strong>Destination</strong>, and all <strong>Milestone Stops</strong> on the map.
                    @else
                        Customers tracking <strong>{{ $shipment->tracking_number }}</strong> can only see the <strong>Current Location</strong> on the map. Other locations are hidden.
                    @endif
                </p>
                <form method="POST" action="{{ route('admin.shipments.map-visibility', $shipment) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="show_other_locations" value="{{ $shipment->show_other_locations ? '0' : '1' }}">
                    <button type="submit" class="btn {{ $shipment->show_other_locations ? 'btn-outline' : 'btn-orange' }}" style="width:100%;">
                        {{ $shipment->show_other_locations ? 'Restrict to Current Location Only' : 'Allow Other Locations on Map' }}
                    </button>
                </form>
            </div>
        </div>

        <div class="admin-card">
            <div class="admin-card-header">
                <h2 class="admin-card-title">Update Status &amp; Add Milestone</h2>
            </div>
            <div class="admin-card-body">
                <form method="POST" action="{{ route('admin.shipments.status', $shipment) }}">
                    @csrf
                    <div class="form-group" style="margin-bottom:14px;">
                        <label class="form-label" for="status_select">New Status *</label>
                        <select id="status_select" name="status" class="form-control" required>
                            @foreach (\App\Models\Shipment::STATUSES as $key => $label)
                                <option value="{{ $key }}" @selected($shipment->status === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group" style="margin-bottom:14px;">
                        <label class="form-label" for="milestone_location">Current Location *</label>
                        <input id="milestone_location" type="text" name="location" class="form-control" required
                               value="{{ old('location', $shipment->current_location ?: $shipment->origin) }}"
                               placeholder="e.g. Memphis Air Hub, TN">
                    </div>
                    <div class="form-group" style="margin-bottom:14px;">
                        <label class="form-label" for="milestone_remark">Update Remark</label>
                        <textarea id="milestone_remark" name="remark" rows="3" class="form-control" placeholder="e.g. Cleared customs inspection and departing for final delivery hub."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;">Post Live Tracking Update</button>
                </form>
            </div>
        </div>

        <div class="admin-card">
            <div class="admin-card-header">
                <h2 class="admin-card-title">Tracking History ({{ $shipment->updates->count() }})</h2>
            </div>
            <div class="admin-card-body">
                <div class="timeline">
                    @forelse ($shipment->updates as $update)
                        <div class="timeline-item">
                            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:3px;">
                                <span class="badge badge-{{ $update->status }}">{{ $update->status_label }}</span>
                                <span style="font-size:11.5px;color:#64748b;">{{ $update->occurred_at?->format('M d, Y g:i A') }}</span>
                            </div>
                            <div style="font-weight:700;font-size:13.5px;color:#091f38;">{{ $update->location }}</div>
                            @if ($update->remark)
                                <div style="font-size:12.5px;color:#475569;margin-top:2px;">{{ $update->remark }}</div>
                            @endif
                        </div>
                    @empty
                        <p style="color:#64748b;margin:0;">No tracking updates recorded yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('copy-email-btn')?.addEventListener('click', function () {
    var text = document.getElementById('client-email-body').innerText;
    navigator.clipboard.writeText(text).then(() => {
        this.textContent = 'Copied to Clipboard!';
        setTimeout(() => { this.textContent = 'Copy Email Message'; }, 2200);
    });
});
</script>
@endpush

