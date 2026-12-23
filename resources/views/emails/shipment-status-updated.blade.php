<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipment Status Update — {{ $shipment->tracking_number }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f3f6fa;font-family:'Segoe UI',Arial,Helvetica,sans-serif;color:#1e293b;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f3f6fa;padding:32px 16px;">
        <tr>
            <td align="center">
                <table width="640" cellpadding="0" cellspacing="0" style="max-width:640px;width:100%;background:#ffffff;border-radius:14px;overflow:hidden;box-shadow:0 12px 35px rgba(15,60,105,0.10);">
                    <tr>
                        <td style="background:linear-gradient(135deg,#091f38 0%,#0F3C69 60%,#1c5b96 100%);padding:28px 36px;text-align:left;">
                            <p style="margin:0 0 6px;color:#FF8C20;font-size:11.5px;font-weight:700;letter-spacing:2px;text-transform:uppercase;">Live Shipment Progress Update</p>
                            <h1 style="margin:0;color:#ffffff;font-size:23px;font-weight:700;line-height:1.3;">{{ config('company.name') }}</h1>
                            <p style="margin:6px 0 0;color:#cbd5e1;font-size:13px;">Tracking Reference: <strong style="color:#ffffff;font-family:'Courier New',monospace;">{{ $shipment->tracking_number }}</strong></p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px 36px;">
                            <p style="margin:0 0 14px;font-size:16px;font-weight:600;color:#0F3C69;">Dear {{ $shipment->recipient_name }},</p>

                            <p style="margin:0 0 18px;font-size:14.5px;line-height:1.7;color:#334155;">
                                We have a new transportation update for your shipment <strong>{{ $shipment->item_name }}</strong>@if($shipment->pet_breed) ({{ $shipment->pet_breed }})@endif.
                            </p>

                            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-left:4px solid #FF8C20;border-radius:10px;padding:18px 20px;margin:0 0 20px;">
                                <p style="margin:0 0 8px;font-size:11.5px;text-transform:uppercase;letter-spacing:1.2px;color:#64748b;font-weight:700;">Latest Verified Checkpoint</p>
                                <p style="margin:4px 0;font-size:15px;"><strong>Status:</strong> <span style="color:#0F3C69;font-weight:700;">{{ $shipment->status_label }}</span></p>
                                <p style="margin:4px 0;font-size:14px;"><strong>Current Location:</strong> {{ $latestUpdate?->location ?? $shipment->current_location ?? $shipment->origin }}</p>
                                @if($latestUpdate?->occurred_at)
                                    <p style="margin:4px 0;font-size:14px;"><strong>Timestamp:</strong> {{ $latestUpdate->occurred_at->format('F j, Y • g:i A') }}</p>
                                @endif
                                @if($latestUpdate?->remark)
                                    <p style="margin:8px 0 0;font-size:13.5px;color:#475569;line-height:1.6;"><strong>Notes:</strong> {{ $latestUpdate->remark }}</p>
                                @endif
                            </div>

                            @if($shipment->delay_notice)
                                <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:8px;padding:12px 16px;margin:0 0 20px;font-size:13.5px;color:#991b1b;">
                                    <strong>Schedule Notice:</strong> {{ $shipment->delay_notice }}
                                </div>
                            @endif

                            <table width="100%" cellpadding="0" cellspacing="0" style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:14px 18px;margin:0 0 22px;font-size:13.5px;color:#334155;">
                                <tr>
                                    <td style="padding:4px 0;"><strong>Route:</strong> {{ $shipment->origin }} &rarr; {{ $shipment->destination }}</td>
                                </tr>
                                @if($shipment->estimated_delivery_date)
                                    <tr>
                                        <td style="padding:4px 0;"><strong>Estimated Arrival:</strong> {{ $shipment->estimated_delivery_date->format('F j, Y') }}@if($shipment->estimated_arrival_time) &bull; {{ $shipment->estimated_arrival_time }}@endif</td>
                                    </tr>
                                @endif
                                @if($shipment->vehicle)
                                    <tr>
                                        <td style="padding:4px 0;"><strong>Assigned Vehicle:</strong> {{ $shipment->vehicle->name }} ({{ $shipment->vehicle->fleet_number }} — {{ $shipment->vehicle->display_title }})</td>
                                    </tr>
                                @endif
                                @if($shipment->driver)
                                    <tr>
                                        <td style="padding:4px 0;"><strong>Assigned Specialist:</strong> {{ $shipment->driver->name }} ({{ $shipment->driver->phone }})</td>
                                    </tr>
                                @endif
                                @if($shipment->temperature_range)
                                    <tr>
                                        <td style="padding:4px 0;"><strong>Climate Control:</strong> {{ $shipment->temperature_range }}</td>
                                    </tr>
                                @endif
                            </table>

                            <div style="text-align:center;margin:26px 0;">
                                <p style="margin:0 0 14px;font-size:13.5px;color:#475569;">Copy your tracking code below and click the button to inspect the live route map, checkpoints, and documents.</p>
                                <div style="display:inline-block;background:#091f38;color:#ffffff;padding:10px 22px;border-radius:8px;font-family:'Courier New',monospace;font-size:18px;font-weight:800;letter-spacing:2px;margin-bottom:16px;">{{ $shipment->tracking_number }}</div><br>
                                <a href="{{ route('track-shipment', ['code' => $shipment->tracking_number]) }}" style="display:inline-block;background:#FF8C20;color:#ffffff;text-decoration:none;font-weight:700;font-size:14.5px;padding:13px 30px;border-radius:50px;">Track Live Shipment</a>
                            </div>

                            <p style="margin:0 0 18px;font-size:14px;line-height:1.65;color:#334155;">
                                Once you have reviewed and confirmed these details, please reply directly to this email or get back to us at <a href="mailto:{{ config('company.email') }}" style="color:#0F3C69;font-weight:700;text-decoration:none;">{{ config('company.email') }}</a> if you have any questions or need assistance.
                            </p>

                            <p style="margin:22px 0 4px;font-size:14.5px;font-weight:700;color:#0F3C69;">Customer Support Team</p>
                            <p style="margin:0;font-size:14.5px;font-weight:700;color:#FF8C20;">{{ config('company.name') }}</p>
                            <p style="margin:6px 0 0;font-size:12.5px;color:#64748b;">Official Line: {{ config('company.phone') }} &bull; {{ config('company.email') }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#f1f5f9;padding:16px 36px;text-align:center;font-size:11.5px;color:#64748b;border-top:1px solid #e2e8f0;">
                            <p style="margin:0 0 3px;font-weight:600;color:#334155;">{{ config('company.legal_name') }}</p>
                            <p style="margin:0;">Original Broker Authority Granted: {{ config('company.broker_authority_date') }} &bull; USDOT Registration: {{ config('company.usdot_registration_date') }}</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>

