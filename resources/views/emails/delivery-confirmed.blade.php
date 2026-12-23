<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Confirmed — {{ $shipment->tracking_number }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f3f6fa;font-family:'Segoe UI',Arial,Helvetica,sans-serif;color:#1e293b;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f3f6fa;padding:32px 16px;">
        <tr>
            <td align="center">
                <table width="640" cellpadding="0" cellspacing="0" style="max-width:640px;width:100%;background:#ffffff;border-radius:14px;overflow:hidden;box-shadow:0 12px 35px rgba(15,60,105,0.10);">
                    <tr>
                        <td style="background:linear-gradient(135deg,#064e3b 0%,#047857 60%,#10b981 100%);padding:28px 36px;text-align:left;">
                            <p style="margin:0 0 6px;color:#d1fae5;font-size:11.5px;font-weight:700;letter-spacing:2px;text-transform:uppercase;">Delivery Completed &amp; Acknowledged</p>
                            <h1 style="margin:0;color:#ffffff;font-size:23px;font-weight:700;line-height:1.3;">{{ config('company.name') }}</h1>
                            <p style="margin:6px 0 0;color:#ecfdf5;font-size:13px;">Tracking Reference: <strong style="color:#ffffff;font-family:'Courier New',monospace;">{{ $shipment->tracking_number }}</strong></p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px 36px;">
                            <p style="margin:0 0 14px;font-size:16px;font-weight:600;color:#0F3C69;">Dear {{ $shipment->recipient_name }},</p>

                            <p style="margin:0 0 18px;font-size:14.5px;line-height:1.7;color:#334155;">
                                Thank you for confirming final delivery of <strong>{{ $shipment->item_name }}</strong>. Your delivery acknowledgment has been officially recorded in our tracking system.
                            </p>

                            <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-left:4px solid #16a34a;border-radius:10px;padding:18px 20px;margin:0 0 22px;">
                                <p style="margin:0 0 8px;font-size:11.5px;text-transform:uppercase;letter-spacing:1.2px;color:#166534;font-weight:700;">Confirmation Record</p>
                                <p style="margin:4px 0;font-size:14px;"><strong>Confirmed By:</strong> {{ $shipment->confirmed_by_name ?: $shipment->recipient_name }}</p>
                                <p style="margin:4px 0;font-size:14px;"><strong>Date &amp; Time:</strong> {{ $shipment->confirmed_by_customer_at?->format('F j, Y • g:i A') ?? now()->format('F j, Y • g:i A') }}</p>
                                <p style="margin:4px 0;font-size:14px;"><strong>Destination:</strong> {{ $shipment->destination }}</p>
                                @if($shipment->confirmed_by_note)
                                    <p style="margin:8px 0 0;font-size:13.5px;color:#14532d;line-height:1.6;"><strong>Customer Note:</strong> &ldquo;{{ $shipment->confirmed_by_note }}&rdquo;</p>
                                @endif
                            </div>

                            <div style="text-align:center;margin:24px 0;">
                                <a href="{{ route('track.receipt', $shipment->tracking_number) }}" style="display:inline-block;background:#0F3C69;color:#ffffff;text-decoration:none;font-weight:700;font-size:14px;padding:12px 28px;border-radius:50px;">View &amp; Print Official Receipt</a>
                            </div>

                            <p style="margin:18px 0 0;font-size:14px;line-height:1.65;color:#475569;">
                                It has been our pleasure serving you. If you need any assistance or have questions regarding your delivery or refundable protection fee, our Customer Support team is always happy to help.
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

