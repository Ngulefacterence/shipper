Dear {{ $shipment->recipient_name }},

We have a new transportation update for your shipment {{ $shipment->item_name }}.

Latest Verified Checkpoint
--------------------------
Tracking Number: {{ $shipment->tracking_number }}
Status: {{ $shipment->status_label }}
Current Location: {{ $latestUpdate?->location ?? $shipment->current_location ?? $shipment->origin }}
@if($latestUpdate?->occurred_at)
Timestamp: {{ $latestUpdate->occurred_at->format('F j, Y • g:i A') }}
@endif
@if($latestUpdate?->remark)
Notes: {{ $latestUpdate->remark }}
@endif
@if($shipment->delay_notice)
Schedule Notice: {{ $shipment->delay_notice }}
@endif

Route: {{ $shipment->origin }} -> {{ $shipment->destination }}
@if($shipment->estimated_delivery_date)
Estimated Arrival: {{ $shipment->estimated_delivery_date->format('F j, Y') }}@if($shipment->estimated_arrival_time) • {{ $shipment->estimated_arrival_time }}@endif

@endif
@if($shipment->vehicle)
Assigned Vehicle: {{ $shipment->vehicle->name }} ({{ $shipment->vehicle->fleet_number }})
@endif
@if($shipment->driver)
Assigned Specialist: {{ $shipment->driver->name }} ({{ $shipment->driver->phone }})
@endif

Track your live shipment here:
{{ route('track-shipment', ['code' => $shipment->tracking_number]) }}

Once you have reviewed and confirmed these details, please reply directly to this email or get back to us at {{ config('company.email') }}.

Customer Support Team
{{ config('company.name') }}
Official Line: {{ config('company.phone') }}
Email: {{ config('company.email') }}

{{ config('company.legal_name') }}
Original Broker Authority Granted: {{ config('company.broker_authority_date') }} | USDOT Registration: {{ config('company.usdot_registration_date') }}
This is a transactional status update sent regarding tracking reference {{ $shipment->tracking_number }}.

