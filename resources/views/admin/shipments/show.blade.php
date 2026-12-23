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
                <h2 class="admin-card-title">Assigned Vehicle &amp; Driver</h2>
                <a href="{{ route('admin.shipments.edit', $shipment) }}" class="btn btn-outline btn-sm">Change Assignment</a>
            </div>
            <div class="admin-card-body">
                <div class="form-grid">
                    <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:14px;">
                        <div class="stat-label" style="margin-bottom:8px;">Assigned Vehicle</div>
                        @if ($shipment->vehicle)
                            @if ($shipment->vehicle->photo_url)
                                <img src="{{ $shipment->vehicle->photo_url }}" alt="{{ $shipment->vehicle->name }}" style="width:100%;height:140px;object-fit:cover;border-radius:9px;margin-bottom:10px;border:1px solid #e2e8f0;">
                            @endif
                            <div style="font-weight:800;color:#091f38;font-size:15px;">{{ $shipment->vehicle->name }}</div>
                            <div style="font-size:12px;color:#ff8c20;font-weight:700;font-family:monospace;">{{ $shipment->vehicle->fleet_number }} &bull; {{ $shipment->vehicle->registration_number ?: 'Reg N/A' }}</div>
                            <div style="font-size:12.5px;color:#475569;margin-top:3px;">{{ $shipment->vehicle->display_title }}</div>
                        @else
                            <div style="color:#64748b;font-size:13px;">No vehicle assigned yet. <a href="{{ route('admin.shipments.edit', $shipment) }}">Assign one now</a>.</div>
                        @endif
                    </div>

                    <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:14px;">
                        <div class="stat-label" style="margin-bottom:8px;">Assigned Driver / Handler</div>
                        @if ($shipment->driver)
                            <div style="display:flex;align-items:center;gap:12px;margin-bottom:10px;">
                                @if ($shipment->driver->photo_url)
                                    <img src="{{ $shipment->driver->photo_url }}" alt="{{ $shipment->driver->name }}" style="width:52px;height:52px;border-radius:50%;object-fit:cover;border:2px solid #fff;box-shadow:0 4px 10px rgba(0,0,0,0.1);">
                                @else
                                    <div class="sidebar-avatar" style="border-radius:50%;width:52px;height:52px;font-size:16px;">{{ $shipment->driver->initials }}</div>
                                @endif
                                <div>
                                    <div style="font-weight:800;color:#091f38;font-size:15px;">{{ $shipment->driver->name }}</div>
                                    <div style="font-size:12px;color:#475569;">{{ $shipment->driver->phone }}</div>
                                </div>
                            </div>
                            <div style="font-size:12.5px;color:#334155;">{{ $shipment->driver->certification ?: 'Certified Operator' }}</div>
                            <div style="font-size:12px;color:#64748b;margin-top:3px;">License: {{ $shipment->driver->license_number ?: 'N/A' }} &bull; {{ $shipment->driver->years_experience }} yrs exp.</div>
                        @else
                            <div style="color:#64748b;font-size:13px;">No driver assigned yet. <a href="{{ route('admin.shipments.edit', $shipment) }}">Assign one now</a>.</div>
                        @endif
                    </div>
                </div>
                @if ($shipment->confirmed_by_customer_at)
                    <div style="margin-top:16px;padding:13px 16px;background:#ecfdf5;border:1px solid #a7f3d0;border-radius:10px;font-size:13px;color:#065f46;">
                        <strong>Delivery Confirmed by Customer:</strong> {{ $shipment->confirmed_by_name }} on {{ $shipment->confirmed_by_customer_at->format('M d, Y • g:i A') }}
                        @if ($shipment->confirmed_by_note)
                            <div style="margin-top:4px;">&ldquo;{{ $shipment->confirmed_by_note }}&rdquo;</div>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <div class="admin-card">
            <div class="admin-card-header">
                <h2 class="admin-card-title">Document Centre (Vet Records, Vaccination &amp; Permits)</h2>
            </div>
            <div class="admin-card-body">
                <form method="POST" action="{{ route('admin.shipments.documents.store', $shipment) }}" enctype="multipart/form-data" style="margin-bottom:18px;padding:16px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;">
                    @csrf
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label" for="doc_title">Document Title *</label>
                            <input id="doc_title" type="text" name="title" class="form-control" required placeholder="e.g. Veterinary Health Certificate">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="doc_cat">Category *</label>
                            <select id="doc_cat" name="category" class="form-control" required>
                                @foreach (\App\Models\ShipmentDocument::CATEGORIES as $k => $lbl)
                                    <option value="{{ $k }}">{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="doc_file">File (PDF, JPG, PNG, DOC — max 10MB) *</label>
                            <input id="doc_file" type="file" name="document" class="form-control" required accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="doc_date">Issued Date</label>
                            <input id="doc_date" type="date" name="issued_at" class="form-control" value="{{ now()->format('Y-m-d') }}">
                        </div>
                        <div class="form-group full">
                            <label class="form-label" for="doc_notes">Notes (Optional)</label>
                            <input id="doc_notes" type="text" name="notes" class="form-control" placeholder="e.g. Signed by licensed veterinarian prior to departure">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm" style="margin-top:12px;">Upload Document</button>
                </form>

                @forelse ($shipment->documents as $doc)
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;padding:11px 14px;border:1px solid #e2e8f0;border-radius:10px;margin-bottom:8px;">
                        <div>
                            <div style="font-weight:700;font-size:13.5px;color:#091f38;">{{ $doc->title }}</div>
                            <div style="font-size:12px;color:#64748b;">{{ $doc->category_label }} &bull; Issued {{ $doc->issued_at?->format('M d, Y') ?? 'N/A' }}</div>
                        </div>
                        <div style="display:flex;gap:8px;">
                            <a href="{{ $doc->file_url }}" target="_blank" class="btn btn-outline btn-sm">View</a>
                            <form method="POST" action="{{ route('admin.shipments.documents.destroy', [$shipment, $doc]) }}" onsubmit="return confirm('Remove this document?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p style="margin:0;color:#64748b;font-size:13px;">No veterinary or transportation documents uploaded yet.</p>
                @endforelse
            </div>
        </div>

        <div class="admin-card">
            <div class="admin-card-header">
                <h2 class="admin-card-title">Dynamic Client Email Notification (Ready to Copy / Send)</h2>
                <div style="display:flex;gap:8px;flex-wrap:wrap;">
                    <form method="POST" action="{{ route('admin.shipments.resend-email', $shipment) }}">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-sm">Resend Email Now</button>
                    </form>
                    <button type="button" class="btn btn-orange btn-sm" id="copy-email-btn">Copy Email Message</button>
                </div>
            </div>
            <div class="admin-card-body">
                <p style="margin:0 0 12px;font-size:12.5px;color:#64748b;">
                    Automatic email notifications are active for <strong>{{ $shipment->recipient_email }}</strong> whenever a shipment is created, its status/location changes, or delivery is confirmed. You can also copy this formatted message below anytime.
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
                <form method="POST" action="{{ route('admin.shipments.status', $shipment) }}" enctype="multipart/form-data">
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
                        <label class="form-label" for="milestone_location">Checkpoint Location *</label>
                        <input id="milestone_location" type="text" name="location" class="form-control" required
                               value="{{ old('location', $shipment->current_location ?: $shipment->origin) }}"
                               placeholder="e.g. Bowling Green Checkpoint, KY">
                    </div>
                    <div class="form-grid" style="margin-bottom:14px;">
                        <div class="form-group">
                            <label class="form-label" for="cp_lat">Latitude (optional)</label>
                            <input id="cp_lat" type="number" step="0.000001" name="latitude" class="form-control" placeholder="36.9685">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="cp_lng">Longitude (optional)</label>
                            <input id="cp_lng" type="number" step="0.000001" name="longitude" class="form-control" placeholder="-86.4808">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="cp_speed">Speed (optional)</label>
                            <input id="cp_speed" type="text" name="current_speed" class="form-control" value="{{ $shipment->current_speed }}" placeholder="58 mph">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="cp_dist">Distance Left</label>
                            <input id="cp_dist" type="text" name="distance_remaining" class="form-control" value="{{ $shipment->distance_remaining }}" placeholder="106 km">
                        </div>
                    </div>
                    <div class="form-group" style="margin-bottom:14px;">
                        <label class="form-label" for="cp_time">Checkpoint Timestamp</label>
                        <input id="cp_time" type="datetime-local" name="occurred_at" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}">
                    </div>
                    <div class="form-group" style="margin-bottom:14px;">
                        <label class="form-label" for="cp_photo">Checkpoint / Puppy Photo Update (Optional)</label>
                        <input id="cp_photo" type="file" name="photo" accept="image/png,image/jpeg,image/webp" class="form-control">
                    </div>
                    <div class="form-group" style="margin-bottom:14px;">
                        <label class="form-label" for="milestone_remark">Journey Notes / Welfare Remark</label>
                        <textarea id="milestone_remark" name="remark" rows="3" class="form-control" placeholder="e.g. Comfort stop complete. Fresh water provided, temperature steady at 21°C."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;">Post Live Journey Checkpoint</button>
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
                            @if ($update->photo_url)
                                <a href="{{ $update->photo_url }}" target="_blank" style="display:inline-block;margin-top:8px;">
                                    <img src="{{ $update->photo_url }}" alt="Checkpoint photo" style="height:84px;border-radius:8px;border:1px solid #cbd5e1;object-fit:cover;">
                                </a>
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

