@if(isset($fleetVehicles) && $fleetVehicles->count() > 0)
<section class="ufs-fleet-section" id="our-transportation-fleet">
    <div class="ufs-container">
        <div class="ufs-reviews-header ufs-reveal">
            <span class="ufs-reviews-kicker">Dedicated Modern Equipment</span>
            <h2 class="ufs-reviews-title">Our Transportation Fleet</h2>
            <p class="ufs-reviews-sub">
                Every shipment is assigned a verified, GPS-monitored vehicle operated by our certified specialists—engineered for safe worldwide land, air-transfer, and companion-animal transportation.
            </p>
        </div>

        <div class="ufs-fleet-grid">
            @foreach ($fleetVehicles as $index => $vehicle)
                <article class="ufs-fleet-card ufs-reveal ufs-delay-{{ ($index % 4) + 1 }}">
                    <div class="ufs-fleet-photo">
                        @if ($vehicle->photo_url)
                            <img src="{{ $vehicle->photo_url }}" alt="{{ $vehicle->name }} — {{ $vehicle->display_title }}" loading="lazy">
                        @endif
                        <span class="ufs-fleet-id">{{ $vehicle->fleet_number }}</span>
                        <span class="ufs-fleet-status {{ $vehicle->status }}">{{ $vehicle->status_label }}</span>
                    </div>
                    <div class="ufs-fleet-body">
                        <h3 class="ufs-fleet-name">{{ $vehicle->name }}</h3>
                        <p class="ufs-fleet-type">{{ $vehicle->vehicle_type }} &bull; {{ $vehicle->display_title }}</p>
                        <div class="ufs-fleet-specs">
                            <div><span>Registration</span><strong>{{ $vehicle->registration_number ?: 'Verified' }}</strong></div>
                            <div><span>Capacity</span><strong>{{ $vehicle->weight_capacity ?: 'Standard' }}</strong></div>
                            <div><span>Volume</span><strong>{{ $vehicle->load_volume ?: 'Full Bay' }}</strong></div>
                            <div><span>Climate</span><strong>{{ $vehicle->temperature_control ? 'Controlled' : 'Standard' }}</strong></div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

