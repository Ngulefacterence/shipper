<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Official Shipping Receipt — {{ $shipment->tracking_number }} | {{ config('company.name') }}</title>
    <link rel="icon" href="{{ asset('assets/images/logo.svg') }}">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 28px 16px;
            background: #e2e8f0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            color: #0f172a;
        }
        .receipt-toolbar {
            max-width: 860px;
            margin: 0 auto 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }
        .toolbar-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 8px;
            border: 0;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
        }
        .toolbar-btn.primary { background: #0f3c69; color: #fff; }
        .toolbar-btn.secondary { background: #fff; color: #0f3c69; border: 1px solid #cbd5e1; }

        .receipt-sheet {
            max-width: 860px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 20px 50px rgba(9, 31, 56, 0.14);
            overflow: hidden;
            border: 1px solid #cbd5e1;
        }
        .receipt-header {
            background: linear-gradient(135deg, #091f38 0%, #0f3c69 65%, #194d82 100%);
            color: #ffffff;
            padding: 28px 34px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        .receipt-logo-group {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .receipt-logo-group img {
            height: 46px;
            filter: brightness(0) invert(1);
        }
        .receipt-company {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 0.4px;
        }
        .receipt-sub {
            font-size: 12px;
            color: #cbd5e1;
            margin-top: 2px;
        }
        .receipt-badge-box {
            text-align: right;
        }
        .receipt-doc-title {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #ff8c20;
            font-weight: 800;
        }
        .receipt-tracking-code {
            font-family: "Courier New", monospace;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 1.5px;
            margin-top: 4px;
        }

        .receipt-barcode-strip {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 16px 34px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        .barcode-bars {
            display: flex;
            align-items: stretch;
            height: 44px;
            gap: 2px;
        }
        .barcode-bars span {
            display: inline-block;
            background: #0f172a;
        }
        .verified-stamp {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 14px;
            border-radius: 999px;
            border: 2px solid #16a34a;
            color: #15803d;
            background: #f0fdf4;
            font-weight: 800;
            font-size: 12px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .receipt-body {
            padding: 28px 34px;
        }
        .receipt-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 22px;
        }
        .receipt-box {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 16px 18px;
            background: #ffffff;
        }
        .receipt-box-title {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: #0f3c69;
            margin-bottom: 10px;
            padding-bottom: 6px;
            border-bottom: 1px solid #f1f5f9;
        }
        .receipt-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            font-size: 13px;
            padding: 4px 0;
        }
        .receipt-row .lbl { color: #64748b; }
        .receipt-row .val { font-weight: 700; text-align: right; color: #0f172a; }

        .photo-and-package {
            display: grid;
            grid-template-columns: 230px 1fr;
            gap: 20px;
            margin-bottom: 22px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 16px;
            background: #f8fafc;
        }
        .photo-frame {
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 170px;
        }
        .photo-frame img {
            width: 100%;
            height: 185px;
            object-fit: cover;
            display: block;
        }
        .refundable-panel {
            background: #fff7ed;
            border: 1px solid #fed7aa;
            border-left: 4px solid #ff8c20;
            border-radius: 8px;
            padding: 14px 18px;
            margin-bottom: 22px;
        }
        .authority-footer {
            background: #091f38;
            color: #cbd5e1;
            padding: 18px 34px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            font-size: 12px;
        }
        .authority-footer strong { color: #ffffff; }

        @media (max-width: 720px) {
            .receipt-grid-2, .photo-and-package { grid-template-columns: 1fr; }
            .receipt-badge-box { text-align: left; }
        }
        @media print {
            body { background: #ffffff; padding: 0; }
            .receipt-toolbar { display: none !important; }
            .receipt-sheet { box-shadow: none; border: none; border-radius: 0; max-width: 100%; }
            .receipt-header, .authority-footer, .verified-stamp, .refundable-panel {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
    <div class="receipt-toolbar">
        <a href="javascript:history.back()" class="toolbar-btn secondary">&larr; Back</a>
        <div style="display:flex;gap:10px;">
            <a href="{{ route('track-shipment', ['code' => $shipment->tracking_number]) }}" class="toolbar-btn secondary">Live Tracking Page</a>
            <button type="button" onclick="window.print()" class="toolbar-btn primary">Print Official Receipt</button>
        </div>
    </div>

    <div class="receipt-sheet">
        <div class="receipt-header">
            <div class="receipt-logo-group">
                <img src="{{ asset('assets/images/logo.svg') }}" alt="{{ config('company.name') }}">
                <div>
                    <div class="receipt-company">{{ config('company.legal_name') }}</div>
                    <div class="receipt-sub">Worldwide Land, Air &amp; Sea Freight &bull; 30+ Years Experience &bull; Official Line: {{ config('company.phone') }}</div>
                </div>
            </div>
            <div class="receipt-badge-box">
                <div class="receipt-doc-title">Official Shipment Receipt &amp; Waybill</div>
                <div class="receipt-tracking-code">{{ $shipment->tracking_number }}</div>
            </div>
        </div>

        <div class="receipt-barcode-strip">
            <div>
                <div class="barcode-bars" aria-hidden="true">
                    @foreach ([3,1,2,1,4,1,1,3,2,1,3,1,2,4,1,2,1,3,1,2,1,4,2,1,3,1,1,2,3,1,2,1,4,1,2,3,1,2,1,3] as $w)
                        <span style="width:{{ $w }}px;"></span>
                    @endforeach
                </div>
                <div style="font-family:monospace;font-size:11px;letter-spacing:3px;margin-top:4px;color:#334155;">{{ $shipment->tracking_number }}</div>
            </div>
            <div class="verified-stamp">
                &#10003; SHIPMENT VERIFIED &bull; {{ strtoupper($shipment->status_label) }}
            </div>
        </div>

        <div class="receipt-body">
            <div class="photo-and-package">
                <div class="photo-frame">
                    @if ($shipment->image_url)
                        <img src="{{ $shipment->image_url }}" alt="{{ $shipment->item_name }}">
                    @else
                        <div style="padding:20px;text-align:center;color:#64748b;font-size:12px;">
                            <strong style="display:block;color:#0f3c69;margin-bottom:4px;">{{ strtoupper($shipment->freight_mode_label) }}</strong>
                            Verified Cargo Manifest<br>{{ $shipment->tracking_number }}
                        </div>
                    @endif
                </div>
                <div>
                    <div class="receipt-box-title">Package &amp; Cargo Specification</div>
                    <div style="font-size:18px;font-weight:800;color:#091f38;margin-bottom:6px;">{{ $shipment->item_name }}</div>
                    @if ($shipment->description)
                        <p style="margin:0 0 12px;font-size:13px;color:#475569;line-height:1.5;">{{ $shipment->description }}</p>
                    @endif
                    <div class="receipt-row"><span class="lbl">Category</span><span class="val">{{ $shipment->package_category }}</span></div>
                    <div class="receipt-row"><span class="lbl">Freight Mode</span><span class="val">{{ $shipment->freight_mode_label }}</span></div>
                    <div class="receipt-row"><span class="lbl">Quantity / Weight</span><span class="val">{{ $shipment->quantity }} unit(s) &bull; {{ $shipment->weight ?: 'Standard' }}</span></div>
                    <div class="receipt-row"><span class="lbl">Dimensions</span><span class="val">{{ $shipment->dimensions ?: 'Standard Crate/Parcel' }}</span></div>
                    <div class="receipt-row"><span class="lbl">Dispatch / Est. Delivery</span><span class="val">{{ $shipment->dispatch_date?->format('M d, Y') ?? 'N/A' }} &rarr; {{ $shipment->estimated_delivery_date?->format('M d, Y') ?? 'TBD' }}</span></div>
                </div>
            </div>

            <div class="receipt-grid-2">
                <div class="receipt-box">
                    <div class="receipt-box-title">Shipper / Origin Information</div>
                    <div class="receipt-row"><span class="lbl">Sender Name</span><span class="val">{{ $shipment->sender_name }}</span></div>
                    <div class="receipt-row"><span class="lbl">Origin</span><span class="val">{{ $shipment->origin }}</span></div>
                    @if ($shipment->sender_phone)
                        <div class="receipt-row"><span class="lbl">Phone</span><span class="val">{{ $shipment->sender_phone }}</span></div>
                    @endif
                    @if ($shipment->sender_email)
                        <div class="receipt-row"><span class="lbl">Email</span><span class="val">{{ $shipment->sender_email }}</span></div>
                    @endif
                </div>

                <div class="receipt-box">
                    <div class="receipt-box-title">Consignee / Recipient Information</div>
                    <div class="receipt-row"><span class="lbl">Recipient Name</span><span class="val">{{ $shipment->recipient_name }}</span></div>
                    <div class="receipt-row"><span class="lbl">Destination</span><span class="val">{{ $shipment->destination }}</span></div>
                    <div class="receipt-row"><span class="lbl">Email</span><span class="val">{{ $shipment->recipient_email }}</span></div>
                    @if ($shipment->recipient_phone)
                        <div class="receipt-row"><span class="lbl">Phone</span><span class="val">{{ $shipment->recipient_phone }}</span></div>
                    @endif
                </div>
            </div>

            @if ($shipment->refundable_fee_amount || $shipment->refundable_fee_status !== 'none')
                <div class="refundable-panel">
                    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
                        <strong style="color:#9a3412;font-size:14px;">Refundable Transit / Clearance Protection Fee</strong>
                        <strong style="color:#091f38;font-size:16px;">
                            @if ($shipment->refundable_fee_amount)
                                ${{ number_format((float) $shipment->refundable_fee_amount, 2) }} USD
                            @endif
                            — {{ $shipment->refundable_fee_status_label }}
                        </strong>
                    </div>
                    @if ($shipment->refundable_fee_note)
                        <p style="margin:6px 0 0;font-size:12.5px;color:#7c2d12;">{{ $shipment->refundable_fee_note }}</p>
                    @endif
                </div>
            @endif

            @if ($shipment->notes)
                <div class="receipt-box" style="margin-bottom:20px;">
                    <div class="receipt-box-title">Special Handling &amp; Delivery Notes</div>
                    <p style="margin:0;font-size:13px;color:#334155;">{{ $shipment->notes }}</p>
                </div>
            @endif

            <div style="display:flex;justify-content:space-between;align-items:flex-end;gap:20px;flex-wrap:wrap;padding-top:10px;border-top:1px dashed #cbd5e1;font-size:12px;color:#64748b;">
                <div>
                    <div>Issued Date: <strong>{{ now()->format('F j, Y • g:i A') }}</strong></div>
                    <div>Current Recorded Location: <strong>{{ $shipment->current_location ?: $shipment->origin }}</strong></div>
                </div>
                <div style="text-align:right;">
                    <div style="font-family:Georgia,serif;font-style:italic;font-size:16px;color:#0f3c69;font-weight:700;">Universal Freight Systems Dispatch</div>
                    <div>Authorized Electronic Verification Signature</div>
                </div>
            </div>
        </div>

        <div class="authority-footer">
            <div>
                <strong>{{ config('company.legal_name') }}</strong> &bull; {{ config('company.address') }}
            </div>
            <div>
                Broker Authority: <strong>{{ config('company.broker_authority_date') }}</strong> &bull;
                USDOT Reg.: <strong>{{ config('company.usdot_registration_date') }}</strong> &bull;
                Tel: <strong>{{ config('company.phone') }}</strong>
            </div>
        </div>
    </div>
</body>
</html>

