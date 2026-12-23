@php $editing = isset($vehicle); @endphp

<div class="form-section-title">Vehicle Identity &amp; Registration</div>
<div class="form-grid-3">
    <div class="form-group">
        <label class="form-label" for="name">Vehicle Name *</label>
        <input id="name" name="name" type="text" class="form-control" required value="{{ old('name', $vehicle->name ?? '') }}" placeholder="e.g. Transport Unit 05">
    </div>
    <div class="form-group">
        <label class="form-label" for="fleet_number">Fleet ID Number *</label>
        <input id="fleet_number" name="fleet_number" type="text" class="form-control" style="font-family:monospace;font-weight:700;" required value="{{ old('fleet_number', $vehicle->fleet_number ?? '') }}" placeholder="e.g. UFS-FL-005">
    </div>
    <div class="form-group">
        <label class="form-label" for="status">Availability Status *</label>
        <select id="status" name="status" class="form-control" required>
            @foreach (\App\Models\Vehicle::STATUSES as $key => $label)
                <option value="{{ $key }}" @selected(old('status', $vehicle->status ?? 'available') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label class="form-label" for="vehicle_type">Vehicle Type *</label>
        <select id="vehicle_type" name="vehicle_type" class="form-control" required>
            @foreach (\App\Models\Vehicle::TYPES as $type)
                <option value="{{ $type }}" @selected(old('vehicle_type', $vehicle->vehicle_type ?? 'Pet Transportation Van') === $type)>{{ $type }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label class="form-label" for="make">Make / Brand</label>
        <input id="make" name="make" type="text" class="form-control" value="{{ old('make', $vehicle->make ?? '') }}" placeholder="e.g. Mercedes-Benz, Hyundai">
    </div>
    <div class="form-group">
        <label class="form-label" for="model">Model</label>
        <input id="model" name="model" type="text" class="form-control" value="{{ old('model', $vehicle->model ?? '') }}" placeholder="e.g. Sprinter 2500 Climate-Pro">
    </div>
    <div class="form-group">
        <label class="form-label" for="year">Year</label>
        <input id="year" name="year" type="number" min="1990" max="2035" class="form-control" value="{{ old('year', $vehicle->year ?? date('Y')) }}">
    </div>
    <div class="form-group">
        <label class="form-label" for="registration_number">Registration / Plate #</label>
        <input id="registration_number" name="registration_number" type="text" class="form-control" value="{{ old('registration_number', $vehicle->registration_number ?? '') }}" placeholder="e.g. AL-UFS-8410">
    </div>
    <div class="form-group">
        <label class="form-label" for="gps_tracker_id">GPS Tracker ID</label>
        <input id="gps_tracker_id" name="gps_tracker_id" type="text" class="form-control" value="{{ old('gps_tracker_id', $vehicle->gps_tracker_id ?? '') }}" placeholder="e.g. GPS-UFS-901A">
    </div>
</div>

<div class="form-section-title">Specifications &amp; Photograph</div>
<div class="form-grid-3">
    <div class="form-group">
        <label class="form-label" for="weight_capacity">Weight Capacity</label>
        <input id="weight_capacity" name="weight_capacity" type="text" class="form-control" value="{{ old('weight_capacity', $vehicle->weight_capacity ?? '') }}" placeholder="e.g. 2,250 kg">
    </div>
    <div class="form-group">
        <label class="form-label" for="load_volume">Load Volume</label>
        <input id="load_volume" name="load_volume" type="text" class="form-control" value="{{ old('load_volume', $vehicle->load_volume ?? '') }}" placeholder="e.g. 14.2 m³">
    </div>
    <div class="form-group">
        <label class="form-label" for="space_utilization">Space Utilization (%)</label>
        <input id="space_utilization" name="space_utilization" type="number" min="0" max="100" class="form-control" value="{{ old('space_utilization', $vehicle->space_utilization ?? 65) }}">
    </div>
    <div class="form-group">
        <label class="form-label" for="temperature_control">Climate / Temp. Control</label>
        <input id="temperature_control" name="temperature_control" type="text" class="form-control" value="{{ old('temperature_control', $vehicle->temperature_control ?? '') }}" placeholder="e.g. Dual-Zone HVAC (18°C – 23°C)">
    </div>
    <div class="form-group">
        <label class="form-label" for="rating">Unit Rating (1–5)</label>
        <input id="rating" name="rating" type="number" step="0.1" min="1" max="5" class="form-control" value="{{ old('rating', $vehicle->rating ?? 4.9) }}">
    </div>
    <div class="form-group" style="justify-content:center;">
        <label style="display:flex;align-items:center;gap:8px;font-size:13.5px;font-weight:700;cursor:pointer;margin-top:18px;">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $vehicle->is_featured ?? true))>
            Show in Public Fleet Gallery
        </label>
    </div>
    <div class="form-group full">
        <label class="form-label" for="specifications">Vehicle Specifications &amp; Safety Features</label>
        <textarea id="specifications" name="specifications" rows="3" class="form-control" placeholder="Ventilation, suspension, crate dimensions, backup power, welfare equipment...">{{ old('specifications', $vehicle->specifications ?? '') }}</textarea>
    </div>
    <div class="form-group full">
        <label class="form-label" for="photo">Actual Vehicle Photograph (JPG, PNG, WEBP — max 5MB)</label>
        <div class="upload-dropzone">
            <input id="photo" name="photo" type="file" accept="image/png,image/jpeg,image/webp" class="form-control" style="max-width:420px;margin:0 auto;">
            <div id="veh-preview-wrap" style="margin-top:14px;{{ ($editing && $vehicle->photo_url) ? '' : 'display:none;' }}">
                <img id="veh-preview" src="{{ $editing && $vehicle->photo_url ? $vehicle->photo_url : '' }}" alt="Vehicle Preview" style="max-height:200px;border-radius:12px;border:1px solid #cbd5e1;">
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('photo')?.addEventListener('change', function (e) {
    var f = e.target.files && e.target.files[0];
    if (!f) return;
    var r = new FileReader();
    r.onload = function (ev) {
        document.getElementById('veh-preview').src = ev.target.result;
        document.getElementById('veh-preview-wrap').style.display = 'block';
    };
    r.readAsDataURL(f);
});
</script>
@endpush

