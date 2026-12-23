Dear {{ $shipment->recipient_name }},

Greetings from {{ config('company.name') }}.

We are pleased to introduce ourselves as an experienced transportation and logistics service provider with over 30 years of industry experience and millions of deliveries completed worldwide across Land, Air, and Sea freight.

Shipment Summary
----------------
Tracking Number: {{ $shipment->tracking_number }}
Item / Package: {{ $shipment->item_name }} ({{ $shipment->package_category }})
Freight Mode: {{ $shipment->freight_mode_label }}
Route: {{ $shipment->origin }} -> {{ $shipment->destination }}
Current Status: {{ $shipment->status_label }}
@if($shipment->estimated_delivery_date)
Estimated Delivery: {{ $shipment->estimated_delivery_date->format('F j, Y') }}
@endif

Please kindly find your tracking code and our official website below. Copy the tracking code, click on the link, and track your shipment:
{{ route('track-shipment', ['code' => $shipment->tracking_number]) }}

Once all information is confirmed correct, please reply directly to this email or get back to us at {{ config('company.email') }}.

Thank you for choosing {{ config('company.name') }}.

Customer Support Team
{{ config('company.name') }}
Official Line: {{ config('company.phone') }}
Email: {{ config('company.email') }}

{{ config('company.legal_name') }}
Original Broker Authority Granted: {{ config('company.broker_authority_date') }} | USDOT Registration: {{ config('company.usdot_registration_date') }}
This is a transactional shipment confirmation sent regarding tracking reference {{ $shipment->tracking_number }}.

