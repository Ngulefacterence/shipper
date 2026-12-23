@php $editing = isset($driver); @endphp

<div class="form-grid-3">
    <div class="form-group">
        <label class="form-label" for="name">Full Name *</label>
        <input id="name" name="name" type="text" class="form-control" required value="{{ old('name', $driver->name ?? '') }}" placeholder="e.g. Daniel Carter">
    </div>
    <div class="form-group">
        <label class="form-label" for="phone">Contact Phone *</label>
        <input id="phone" name="phone" type="text" class="form-control" required value="{{ old('phone', $driver->phone ?? '') }}" placeholder="+1 (937) 965-5387">
    </div>
    <div class="form-group">
        <label class="form-label" for="email">Email Address</label>
        <input id="email" name="email" type="email" class="form-control" value="{{ old('email', $driver->email ?? '') }}" placeholder="driver@ufsystems.com">
    </div>
    <div class="form-group">
        <label class="form-label" for="license_number">License / CDL Number</label>
        <input id="license_number" name="license_number" type="text" class="form-control" value="{{ old('license_number', $driver->license_number ?? '') }}" placeholder="CDL-A-OH-482910">
    </div>
    <div class="form-group">
        <label class="form-label" for="certification">Certification / Specialty</label>
        <input id="certification" name="certification" type="text" class="form-control" value="{{ old('certification', $driver->certification ?? '') }}" placeholder="USDA Class T Live Animal Specialist">
    </div>
    <div class="form-group">
        <label class="form-label" for="status">Duty Status *</label>
        <select id="status" name="status" class="form-control" required>
            @foreach (\App\Models\Driver::STATUSES as $key => $label)
                <option value="{{ $key }}" @selected(old('status', $driver->status ?? 'available') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label class="form-label" for="years_experience">Years Experience</label>
        <input id="years_experience" name="years_experience" type="number" min="0" max="60" class="form-control" value="{{ old('years_experience', $driver->years_experience ?? 5) }}">
    </div>
    <div class="form-group">
        <label class="form-label" for="rating">Rating (1–5)</label>
        <input id="rating" name="rating" type="number" step="0.1" min="1" max="5" class="form-control" value="{{ old('rating', $driver->rating ?? 4.9) }}">
    </div>
    <div class="form-group">
        <label class="form-label" for="photo">Driver Photo (Optional)</label>
        <input id="photo" name="photo" type="file" accept="image/png,image/jpeg,image/webp" class="form-control">
    </div>
    <div class="form-group full">
        <label class="form-label" for="bio">Profile Summary / Qualifications</label>
        <textarea id="bio" name="bio" rows="3" class="form-control" placeholder="Brief summary of driver qualifications and pet/freight handling background...">{{ old('bio', $driver->bio ?? '') }}</textarea>
    </div>
</div>

