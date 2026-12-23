Dear {{ $shipment->recipient_name }},

Thank you for confirming final delivery of {{ $shipment->item_name }}. Your delivery acknowledgment has been officially recorded.

Confirmation Record
-------------------
Tracking Number: {{ $shipment->tracking_number }}
Confirmed By: {{ $shipment->confirmed_by_name ?: $shipment->recipient_name }}
Date & Time: {{ $shipment->confirmed_by_customer_at?->format('F j, Y • g:i A') ?? now()->format('F j, Y • g:i A') }}
Destination: {{ $shipment->destination }}
@if($shipment->confirmed_by_note)
Customer Note: {{ $shipment->confirmed_by_note }}
@endif

View & Print Official Receipt:
{{ route('track.receipt', $shipment->tracking_number) }}

If you have any questions, simply reply directly to this email ({{ config('company.email') }}).

Customer Support Team
{{ config('company.name') }}
Official Line: {{ config('company.phone') }}
Email: {{ config('company.email') }}

{{ config('company.legal_name') }}
Original Broker Authority Granted: {{ config('company.broker_authority_date') }} | USDOT Registration: {{ config('company.usdot_registration_date') }}
This is a transactional delivery confirmation sent regarding tracking reference {{ $shipment->tracking_number }}.

