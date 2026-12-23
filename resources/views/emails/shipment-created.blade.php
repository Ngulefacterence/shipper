<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $shipment->email_subject }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f3f6fa;font-family:'Segoe UI',Arial,Helvetica,sans-serif;color:#1e293b;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f3f6fa;padding:32px 16px;">
        <tr>
            <td align="center">
                <table width="640" cellpadding="0" cellspacing="0" style="max-width:640px;width:100%;background:#ffffff;border-radius:14px;overflow:hidden;box-shadow:0 12px 35px rgba(15,60,105,0.10);">
                    <tr>
                        <td style="background:linear-gradient(135deg,#091f38 0%,#0F3C69 60%,#1c5b96 100%);padding:30px 36px;text-align:left;">
                            <p style="margin:0 0 6px;color:#FF8C20;font-size:12px;font-weight:700;letter-spacing:2px;text-transform:uppercase;">Official Shipment Dispatch Notice</p>
                            <h1 style="margin:0;color:#ffffff;font-size:24px;font-weight:700;line-height:1.3;">{{ config('company.name') }}</h1>
                            <p style="margin:8px 0 0;color:#cbd5e1;font-size:13px;">Worldwide Land, Air &amp; Sea Freight &bull; Over 30 Years of Industry Experience</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px 36px;">
                            <p style="margin:0 0 18px;font-size:16px;font-weight:600;color:#0F3C69;">Dear {{ $shipment->recipient_name }},</p>

                            <p style="margin:0 0 16px;font-size:15px;line-height:1.7;color:#334155;">
                                Greetings from <strong>{{ config('company.name') }}</strong>.
                            </p>

                            <p style="margin:0 0 16px;font-size:15px;line-height:1.7;color:#334155;">
                                We are pleased to introduce ourselves as an experienced transportation and logistics service provider with <strong>over 30 years of industry experience</strong> and <strong>millions of deliveries completed</strong> worldwide. Our team is committed to providing reliable, professional, and carefully coordinated transportation services across <strong>Land Freight, Air Freight, and Sea Freight</strong>—ensuring every client package is delivered safely.
                            </p>

                            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-left:4px solid #FF8C20;border-radius:8px;padding:18px 20px;margin:22px 0;">
                                <p style="margin:0 0 8px;font-size:12px;text-transform:uppercase;letter-spacing:1px;color:#64748b;font-weight:700;">Shipment Summary</p>
                                <p style="margin:4px 0;font-size:14px;"><strong>Item / Package:</strong> {{ $shipment->item_name }} ({{ $shipment->package_category }})</p>
                                <p style="margin:4px 0;font-size:14px;"><strong>Freight Mode:</strong> {{ $shipment->freight_mode_label }}</p>
                                <p style="margin:4px 0;font-size:14px;"><strong>Route:</strong> {{ $shipment->origin }} &rarr; {{ $shipment->destination }}</p>
                                <p style="margin:4px 0;font-size:14px;"><strong>Current Status:</strong> {{ $shipment->status_label }}</p>
                                @if($shipment->estimated_delivery_date)
                                <p style="margin:4px 0;font-size:14px;"><strong>Estimated Delivery:</strong> {{ $shipment->estimated_delivery_date->format('F j, Y') }}</p>
                                @endif
                            </div>

                            <p style="margin:0 0 16px;font-size:15px;line-height:1.7;color:#334155;">
                                Please kindly find your tracking code and our official website below. Copy the tracking code, click on the link, and track your shipment. Once all information is confirmed correct, please reply directly to this email or get back to us at <a href="mailto:{{ config('company.email') }}" style="color:#0F3C69;font-weight:700;text-decoration:none;">{{ config('company.email') }}</a>.
                            </p>

                            <div style="background:#091f38;border-radius:10px;padding:24px;text-align:center;margin:24px 0;">
                                <p style="margin:0 0 8px;color:#94a3b8;font-size:12px;letter-spacing:1.5px;text-transform:uppercase;">Your Official Tracking Number</p>
                                <p style="margin:0 0 18px;color:#ffffff;font-size:26px;font-weight:800;letter-spacing:2.5px;font-family:'Courier New',monospace;">{{ $shipment->tracking_number }}</p>
                                <a href="{{ route('track-shipment', ['code' => $shipment->tracking_number]) }}" style="display:inline-block;background:#FF8C20;color:#ffffff;text-decoration:none;font-weight:700;font-size:15px;padding:13px 30px;border-radius:50px;">Track Your Shipment Now</a>
                            </div>

                            <p style="margin:0 0 16px;font-size:15px;line-height:1.7;color:#334155;">
                                Thank you for choosing {{ config('company.name') }}. If you have any questions or need assistance, simply reply to <a href="mailto:{{ config('company.email') }}" style="color:#0F3C69;font-weight:700;text-decoration:none;">{{ config('company.email') }}</a>—our Customer Support team is always available to help.
                            </p>

                            <p style="margin:24px 0 4px;font-size:15px;font-weight:700;color:#0F3C69;">Customer Support Team</p>
                            <p style="margin:0;font-size:15px;font-weight:700;color:#FF8C20;">{{ config('company.name') }}</p>
                            <p style="margin:6px 0 0;font-size:13px;color:#64748b;">Official Line: {{ config('company.phone') }} &bull; Email: <a href="mailto:{{ config('company.email') }}" style="color:#64748b;text-decoration:none;">{{ config('company.email') }}</a></p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#f1f5f9;padding:18px 36px;text-align:center;font-size:12px;color:#64748b;border-top:1px solid #e2e8f0;">
                            <p style="margin:0 0 4px;font-weight:600;color:#334155;">{{ config('company.legal_name') }}</p>
                            <p style="margin:0;">Original Broker Authority Granted: {{ config('company.broker_authority_date') }} &bull; USDOT Registration: {{ config('company.usdot_registration_date') }}</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>

