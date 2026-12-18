<div class="form-grid">
    <div class="form-group">
        <label class="form-label" for="client_name">Client Name *</label>
        <input id="client_name" name="client_name" type="text" class="form-control" required
               value="{{ old('client_name', $review->client_name ?? '') }}" placeholder="e.g. Ronald Blois">
    </div>

    <div class="form-group">
        <label class="form-label" for="client_location">Client Location</label>
        <input id="client_location" name="client_location" type="text" class="form-control"
               value="{{ old('client_location', $review->client_location ?? '') }}" placeholder="e.g. Nashville, TN">
    </div>

    <div class="form-group">
        <label class="form-label" for="package_type">Package / Product Shipped</label>
        <input id="package_type" name="package_type" type="text" class="form-control"
               value="{{ old('package_type', $review->package_type ?? '') }}" placeholder="e.g. Commercial Electronics, Household Goods, Pet Transport">
    </div>

    <div class="form-group">
        <label class="form-label" for="freight_mode">Freight Mode</label>
        <select id="freight_mode" name="freight_mode" class="form-control">
            <option value="">Select Mode</option>
            @foreach (['Land Freight', 'Air Freight', 'Sea Freight'] as $mode)
                <option value="{{ $mode }}" @selected(old('freight_mode', $review->freight_mode ?? '') === $mode)>{{ $mode }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label class="form-label" for="rating">Rating (1–5 Stars) *</label>
        <select id="rating" name="rating" class="form-control" required>
            @for ($i = 5; $i >= 1; $i--)
                <option value="{{ $i }}" @selected((int) old('rating', $review->rating ?? 5) === $i)>{{ $i }} {{ $i === 1 ? 'Star' : 'Stars' }} ({{ str_repeat('★', $i) }})</option>
            @endfor
        </select>
    </div>

    <div class="form-group">
        <label class="form-label" for="status">Publication Status *</label>
        <select id="status" name="status" class="form-control" required>
            @foreach (\App\Models\Review::STATUSES as $key => $label)
                <option value="{{ $key }}" @selected(old('status', $review->status ?? 'approved') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label class="form-label" for="title">Review Headline</label>
        <input id="title" name="title" type="text" class="form-control"
               value="{{ old('title', $review->title ?? '') }}" placeholder="e.g. Paid all fees, received package safely & got full refund!">
    </div>

    <div class="form-group">
        <label class="form-label" for="reviewed_at">Review Date</label>
        <input id="reviewed_at" name="reviewed_at" type="date" class="form-control"
               value="{{ old('reviewed_at', isset($review->reviewed_at) ? $review->reviewed_at->format('Y-m-d') : now()->format('Y-m-d')) }}">
    </div>

    <div class="form-group full">
        <label class="form-label" for="content">Client Testimonial Content *</label>
        <textarea id="content" name="content" rows="4" class="form-control" required placeholder="Paste the client's review message here...">{{ old('content', $review->content ?? '') }}</textarea>
    </div>

    <div class="form-group full" style="flex-direction:row;gap:24px;flex-wrap:wrap;">
        <label style="display:flex;align-items:center;gap:8px;font-size:13.5px;font-weight:600;cursor:pointer;">
            <input type="checkbox" name="verified_delivery" value="1" @checked(old('verified_delivery', $review->verified_delivery ?? true))>
            Show "Verified Delivery" Badge
        </label>
        <label style="display:flex;align-items:center;gap:8px;font-size:13.5px;font-weight:600;cursor:pointer;">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $review->is_featured ?? false))>
            Feature on Home Page
        </label>
    </div>
</div>

