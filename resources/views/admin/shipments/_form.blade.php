@php
    $editing = isset($shipment);
@endphp

<div class="form-section-title">1. Shipment &amp; Package Details</div>
<div class="form-grid-3">
    <div class="form-group">
        <label class="form-label" for="tracking_number">Tracking Number</label>
        <input id="tracking_number" name="tracking_number" type="text" class="form-control" style="font-family:monospace;font-weight:700;"
               value="{{ old('tracking_number', $shipment->tracking_number ?? ($suggestedTracking ?? '')) }}"
               placeholder="Auto-generated if blank">
    </div>

    <div class="form-group">
        <label class="form-label" for="freight_mode">Freight Mode *</label>
        <select id="freight_mode" name="freight_mode" class="form-control" required>
            @foreach (\App\Models\Shipment::FREIGHT_MODES as $key => $label)
                <option value="{{ $key }}" @selected(old('freight_mode', $shipment->freight_mode ?? 'land') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label class="form-label" for="status">Current Status *</label>
        <select id="status" name="status" class="form-control" required>
            @foreach (\App\Models\Shipment::STATUSES as $key => $label)
                <option value="{{ $key }}" @selected(old('status', $shipment->status ?? 'pending') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label class="form-label" for="item_name">Package / Product Name *</label>
        <input id="item_name" name="item_name" type="text" class="form-control" required
               value="{{ old('item_name', $shipment->item_name ?? '') }}"
               placeholder="e.g. Industrial CNC Module, Electronics, Golden Retriever Puppy">
    </div>

    <div class="form-group">
        <label class="form-label" for="package_category">Package Category *</label>
        <select id="package_category" name="package_category" class="form-control" required>
            @foreach (\App\Models\Shipment::PACKAGE_CATEGORIES as $cat)
                <option value="{{ $cat }}" @selected(old('package_category', $shipment->package_category ?? 'Commercial Cargo') === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label class="form-label" for="pet_breed">Breed / Model / Sub-Type</label>
        <input id="pet_breed" name="pet_breed" type="text" class="form-control"
               value="{{ old('pet_breed', $shipment->pet_breed ?? '') }}"
               placeholder="e.g. Purebred Golden Retriever • 10 Weeks Old">
    </div>

    <div class="form-group">
        <label class="form-label" for="vehicle_id">Assigned Fleet Vehicle</label>
        <select id="vehicle_id" name="vehicle_id" class="form-control">
            <option value="">No Vehicle Assigned</option>
            @foreach ($vehicles ?? [] as $vehicle)
                <option value="{{ $vehicle->id }}" @selected((int) old('vehicle_id', $shipment->vehicle_id ?? 0) === $vehicle->id)>
                    {{ $vehicle->name }} ({{ $vehicle->fleet_number }} — {{ $vehicle->display_title }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label class="form-label" for="driver_id">Assigned Driver / Handler</label>
        <select id="driver_id" name="driver_id" class="form-control">
            <option value="">No Driver Assigned</option>
            @foreach ($drivers ?? [] as $driver)
                <option value="{{ $driver->id }}" @selected((int) old('driver_id', $shipment->driver_id ?? 0) === $driver->id)>
                    {{ $driver->name }} — {{ $driver->phone }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label class="form-label" for="quantity">Quantity *</label>
        <input id="quantity" name="quantity" type="number" min="1" class="form-control" required
               value="{{ old('quantity', $shipment->quantity ?? 1) }}">
    </div>

    <div class="form-group">
        <label class="form-label" for="weight">Weight</label>
        <input id="weight" name="weight" type="text" class="form-control"
               value="{{ old('weight', $shipment->weight ?? '') }}" placeholder="e.g. 24.5 kg / 54 lbs">
    </div>

    <div class="form-group">
        <label class="form-label" for="dimensions">Dimensions</label>
        <input id="dimensions" name="dimensions" type="text" class="form-control"
               value="{{ old('dimensions', $shipment->dimensions ?? '') }}" placeholder="e.g. 60 x 45 x 40 cm">
    </div>

    <div class="form-group">
        <label class="form-label" for="delivery_label">Email Headline / Delivery Label</label>
        <input id="delivery_label" name="delivery_label" type="text" class="form-control"
               value="{{ old('delivery_label', $shipment->delivery_label ?? '') }}" placeholder="e.g. Scheduled Delivery Today">
    </div>

    <div class="form-group full">
        <label class="form-label" for="description">Package Description</label>
        <textarea id="description" name="description" rows="2" class="form-control" placeholder="Contents, handling instructions, packaging type...">{{ old('description', $shipment->description ?? '') }}</textarea>
    </div>

    <div class="form-group full">
        <label class="form-label" for="image">Upload Package / Shipment Photo (Displayed on Live Tracking &amp; Official Receipt)</label>
        <div class="upload-dropzone">
            <div style="margin-bottom:8px;color:#0f3c69;font-weight:700;font-size:14px;">Select a high-resolution package image (JPG, PNG, WEBP — max 5MB)</div>
            <input id="image" name="image" type="file" accept="image/png,image/jpeg,image/webp" class="form-control" style="max-width:420px;margin:0 auto;">
            <div id="image-preview-wrap" style="margin-top:14px;{{ ($editing && $shipment->image_url) ? '' : 'display:none;' }}">
                <img id="image-preview" src="{{ $editing && $shipment->image_url ? $shipment->image_url : '' }}" alt="Shipment Preview" style="max-height:200px;border-radius:12px;border:1px solid #cbd5e1;box-shadow:0 8px 20px rgba(0,0,0,0.08);">
            </div>
        </div>
    </div>
</div>

<div class="form-section-title">2. Sender &amp; Recipient Details</div>
<div class="form-grid">
    <div class="form-group">
        <label class="form-label" for="sender_name">Shipper / Sender Name *</label>
        <input id="sender_name" name="sender_name" type="text" class="form-control" required
               value="{{ old('sender_name', $shipment->sender_name ?? '') }}" placeholder="Company or Individual">
    </div>

    <div class="form-group">
        <label class="form-label" for="recipient_name">Client / Recipient Name *</label>
        <input id="recipient_name" name="recipient_name" type="text" class="form-control" required
               value="{{ old('recipient_name', $shipment->recipient_name ?? '') }}" placeholder="e.g. Ronald Blois">
    </div>

    <div class="form-group">
        <label class="form-label" for="sender_email">Sender Email</label>
        <input id="sender_email" name="sender_email" type="email" class="form-control"
               value="{{ old('sender_email', $shipment->sender_email ?? '') }}">
    </div>

    <div class="form-group">
        <label class="form-label" for="recipient_email">Client / Recipient Email *</label>
        <input id="recipient_email" name="recipient_email" type="email" class="form-control" required
               value="{{ old('recipient_email', $shipment->recipient_email ?? '') }}" placeholder="client@example.com">
    </div>

    <div class="form-group">
        <label class="form-label" for="sender_phone">Sender Phone</label>
        <input id="sender_phone" name="sender_phone" type="text" class="form-control"
               value="{{ old('sender_phone', $shipment->sender_phone ?? '') }}">
    </div>

    <div class="form-group">
        <label class="form-label" for="recipient_phone">Client / Recipient Phone</label>
        <input id="recipient_phone" name="recipient_phone" type="text" class="form-control"
               value="{{ old('recipient_phone', $shipment->recipient_phone ?? '') }}">
    </div>

    <div class="form-group">
        <label class="form-label" for="origin">Origin Location *</label>
        <input id="origin" name="origin" type="text" class="form-control" required
               value="{{ old('origin', $shipment->origin ?? '') }}" placeholder="City, State, Country">
    </div>

    <div class="form-group">
        <label class="form-label" for="destination">Destination Address *</label>
        <input id="destination" name="destination" type="text" class="form-control" required
               value="{{ old('destination', $shipment->destination ?? '') }}" placeholder="Full delivery city/address">
    </div>
</div>

<div class="form-section-title">3. Route Schedule &amp; Refundable Fee Details</div>
<div class="form-grid-3">
    <div class="form-group">
        <label class="form-label" for="current_location">Current Location</label>
        <input id="current_location" name="current_location" type="text" class="form-control"
               value="{{ old('current_location', $shipment->current_location ?? '') }}" placeholder="Defaults to Origin">
    </div>

    <div class="form-group full">
        <label style="display:flex;align-items:flex-start;gap:12px;padding:14px 16px;border-radius:12px;background:#f8fafd;border:1.5px solid #dbe3ee;cursor:pointer;">
            <input type="checkbox" name="show_other_locations" value="1"
                   style="width:18px;height:18px;margin-top:2px;accent-color:#0f3c69;flex-shrink:0;"
                   @checked(old('show_other_locations', $shipment->show_other_locations ?? false))>
            <span>
                <span style="display:block;font-weight:700;font-size:13.5px;color:#091f38;">Allow Other Locations on Tracking Map</span>
                <span style="display:block;font-size:12.5px;color:#64748b;margin-top:2px;">When disabled (default), customers only see the <strong>Current Location</strong> pin on Google Maps. When enabled, they can also view the <strong>Full Route</strong>, <strong>Origin</strong>, <strong>Destination</strong>, and all <strong>Milestone Stops</strong> on the map.</span>
            </span>
        </label>
    </div>

    <div class="form-group">
        <label class="form-label" for="dispatch_date">Dispatch Date</label>
        <input id="dispatch_date" name="dispatch_date" type="date" class="form-control"
               value="{{ old('dispatch_date', isset($shipment->dispatch_date) ? $shipment->dispatch_date->format('Y-m-d') : now()->format('Y-m-d')) }}">
    </div>

    <div class="form-group">
        <label class="form-label" for="estimated_delivery_date">Estimated Delivery Date</label>
        <input id="estimated_delivery_date" name="estimated_delivery_date" type="date" class="form-control"
               value="{{ old('estimated_delivery_date', isset($shipment->estimated_delivery_date) ? $shipment->estimated_delivery_date->format('Y-m-d') : '') }}">
    </div>

    <div class="form-group">
        <label class="form-label" for="estimated_arrival_time">Estimated Arrival Time (ETA)</label>
        <input id="estimated_arrival_time" name="estimated_arrival_time" type="text" class="form-control"
               value="{{ old('estimated_arrival_time', $shipment->estimated_arrival_time ?? '') }}" placeholder="e.g. 04:15 PM CST">
    </div>

    <div class="form-group">
        <label class="form-label" for="current_speed">Current Vehicle Speed</label>
        <input id="current_speed" name="current_speed" type="text" class="form-control"
               value="{{ old('current_speed', $shipment->current_speed ?? '') }}" placeholder="e.g. 58 mph">
    </div>

    <div class="form-group">
        <label class="form-label" for="distance_remaining">Distance Remaining</label>
        <input id="distance_remaining" name="distance_remaining" type="text" class="form-control"
               value="{{ old('distance_remaining', $shipment->distance_remaining ?? '') }}" placeholder="e.g. 106 km">
    </div>

    <div class="form-group full">
        <label class="form-label" for="delay_notice">Delay Notice (Leave blank if on schedule)</label>
        <input id="delay_notice" name="delay_notice" type="text" class="form-control"
               value="{{ old('delay_notice', $shipment->delay_notice ?? '') }}" placeholder="e.g. 45-minute delay due to weather inspection at Louisville hub.">
    </div>

    <div class="form-group">
        <label class="form-label" for="refundable_fee_amount">Refundable Fee / Deposit ($ USD)</label>
        <input id="refundable_fee_amount" name="refundable_fee_amount" type="number" step="0.01" min="0" class="form-control"
               value="{{ old('refundable_fee_amount', $shipment->refundable_fee_amount ?? '') }}" placeholder="e.g. 350.00">
    </div>

    <div class="form-group">
        <label class="form-label" for="refundable_fee_status">Refundable Fee Status *</label>
        <select id="refundable_fee_status" name="refundable_fee_status" class="form-control" required>
            @foreach (\App\Models\Shipment::REFUNDABLE_FEE_STATUSES as $key => $label)
                <option value="{{ $key }}" @selected(old('refundable_fee_status', $shipment->refundable_fee_status ?? 'none') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label class="form-label" for="refundable_fee_note">Refundable Fee Explanation (Visible to Client)</label>
        <input id="refundable_fee_note" name="refundable_fee_note" type="text" class="form-control"
               value="{{ old('refundable_fee_note', $shipment->refundable_fee_note ?? '') }}" placeholder="100% refundable upon confirmed delivery">
    </div>

    <div class="form-group full">
        <label class="form-label" for="notes">Special Delivery Notes</label>
        <textarea id="notes" name="notes" rows="2" class="form-control" placeholder="Handling notes, delivery instructions...">{{ old('notes', $shipment->notes ?? '') }}</textarea>
    </div>
</div>

<div class="form-section-title">4. Interactive Map Coordinates (Optional — for exact Leaflet pin placement)</div>
<div class="form-grid-3">
    <div class="form-group">
        <label class="form-label" for="origin_lat">Origin Latitude</label>
        <input id="origin_lat" name="origin_lat" type="number" step="0.000001" class="form-control" value="{{ old('origin_lat', $shipment->origin_lat ?? '') }}" placeholder="e.g. 39.7589">
    </div>
    <div class="form-group">
        <label class="form-label" for="current_lat">Current Latitude</label>
        <input id="current_lat" name="current_lat" type="number" step="0.000001" class="form-control" value="{{ old('current_lat', $shipment->current_lat ?? '') }}" placeholder="e.g. 36.9685">
    </div>
    <div class="form-group">
        <label class="form-label" for="destination_lat">Destination Latitude</label>
        <input id="destination_lat" name="destination_lat" type="number" step="0.000001" class="form-control" value="{{ old('destination_lat', $shipment->destination_lat ?? '') }}" placeholder="e.g. 36.1627">
    </div>
    <div class="form-group">
        <label class="form-label" for="origin_lng">Origin Longitude</label>
        <input id="origin_lng" name="origin_lng" type="number" step="0.000001" class="form-control" value="{{ old('origin_lng', $shipment->origin_lng ?? '') }}" placeholder="e.g. -84.1916">
    </div>
    <div class="form-group">
        <label class="form-label" for="current_lng">Current Longitude</label>
        <input id="current_lng" name="current_lng" type="number" step="0.000001" class="form-control" value="{{ old('current_lng', $shipment->current_lng ?? '') }}" placeholder="e.g. -86.4808">
    </div>
    <div class="form-group">
        <label class="form-label" for="destination_lng">Destination Longitude</label>
        <input id="destination_lng" name="destination_lng" type="number" step="0.000001" class="form-control" value="{{ old('destination_lng', $shipment->destination_lng ?? '') }}" placeholder="e.g. -86.7816">
    </div>
</div>

<div class="form-section-title">5. Pet Safety, Climate &amp; Welfare Details</div>
<div class="form-grid">
    <div class="form-group">
        <label class="form-label" for="temperature_range">Climate / Temperature Range</label>
        <input id="temperature_range" name="temperature_range" type="text" class="form-control" value="{{ old('temperature_range', $shipment->temperature_range ?? '') }}" placeholder="e.g. 20°C – 22°C Climate Controlled">
    </div>
    <div class="form-group">
        <label class="form-label" for="last_welfare_check_at">Last Welfare / Safety Check</label>
        <input id="last_welfare_check_at" name="last_welfare_check_at" type="datetime-local" class="form-control" value="{{ old('last_welfare_check_at', isset($shipment->last_welfare_check_at) ? $shipment->last_welfare_check_at->format('Y-m-d\TH:i') : '') }}">
    </div>
    <div class="form-group full">
        <label class="form-label" for="welfare_notes">Transportation Arrangements &amp; Welfare Check Notes</label>
        <textarea id="welfare_notes" name="welfare_notes" rows="3" class="form-control" placeholder="Hydration breaks, veterinary check status, crate ventilation, handling protocol...">{{ old('welfare_notes', $shipment->welfare_notes ?? '') }}</textarea>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('image')?.addEventListener('change', function (e) {
    var file = e.target.files && e.target.files[0];
    if (!file) return;
    var reader = new FileReader();
    reader.onload = function (ev) {
        var wrap = document.getElementById('image-preview-wrap');
        var img = document.getElementById('image-preview');
        img.src = ev.target.result;
        wrap.style.display = 'block';
    };
    reader.readAsDataURL(file);
});
</script>
@endpush

