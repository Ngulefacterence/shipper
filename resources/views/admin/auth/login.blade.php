<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — {{ config('company.name') }}</title>
    <link rel="icon" href="{{ asset('assets/images/logo.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin-body">
<div class="login-split">
    <div class="login-showcase">
        <div style="display:flex;align-items:center;gap:14px;">
            <div class="admin-brand-mark" style="width:48px;height:48px;">
                <img src="{{ asset('assets/images/logo.svg') }}" alt="{{ config('company.name') }}" style="height:28px;">
            </div>
            <div>
                <div style="font-size:18px;font-weight:800;letter-spacing:-0.3px;">{{ config('company.legal_name') }}</div>
                <div style="font-size:11.5px;color:#ff8c20;font-weight:700;letter-spacing:1.3px;text-transform:uppercase;">Global Logistics Command Center</div>
            </div>
        </div>

        <div style="max-width:480px;position:relative;z-index:2;">
            <div class="dash-hero-kicker"><span class="live-dot"></span> Worldwide Tracking &amp; Dispatch</div>
            <h1 style="margin:0 0 14px;font-size:38px;font-weight:800;line-height:1.15;letter-spacing:-0.8px;">
                Manage Every Global Shipment With Precision.
            </h1>
            <p style="margin:0 0 28px;color:#cbd5e1;font-size:15.5px;line-height:1.65;">
                Create verified Land, Air, and Sea shipments, upload package photos, print official waybill receipts, and publish verified client testimonials from one unified workspace.
            </p>

            <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:14px;">
                <div style="background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.10);border-radius:14px;padding:16px;">
                    <div style="font-size:20px;font-weight:800;color:#ff8c20;">30+ Years</div>
                    <div style="font-size:12.5px;color:#cbd5e1;margin-top:2px;">Millions of deliveries completed</div>
                </div>
                <div style="background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.10);border-radius:14px;padding:16px;">
                    <div style="font-size:20px;font-weight:800;color:#38bdf8;">May 27, 2003</div>
                    <div style="font-size:12.5px;color:#cbd5e1;margin-top:2px;">Original Broker Authority</div>
                </div>
            </div>
        </div>

        <div style="font-size:12.5px;color:#94a3b8;position:relative;z-index:2;">
            USDOT Registration: <strong style="color:#fff;">{{ config('company.usdot_registration_date') }}</strong> &bull;
            Official Line: <strong style="color:#fff;">{{ config('company.phone') }}</strong>
        </div>
    </div>

    <div class="login-form-pane">
        <div class="login-card">
            <div style="margin-bottom:26px;">
                <span style="display:inline-block;padding:4px 11px;border-radius:999px;background:#fff7ed;color:#ea580c;font-size:11px;font-weight:800;letter-spacing:1px;text-transform:uppercase;margin-bottom:10px;">Administrator Access</span>
                <h2 style="margin:0 0 6px;font-size:24px;font-weight:800;color:#091f38;letter-spacing:-0.4px;">Welcome back</h2>
                <p style="margin:0;font-size:13.5px;color:#64748b;">Sign in to manage shipments, tracking updates, and reviews.</p>
            </div>

            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}">
                @csrf
                <div class="form-group" style="margin-bottom:16px;">
                    <label class="form-label" for="email">Administrator Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="admin@ufsystems.com" required autofocus>
                </div>

                <div class="form-group" style="margin-bottom:16px;">
                    <label class="form-label" for="password">Password</label>
                    <input id="password" type="password" name="password" class="form-control" placeholder="Enter your password" required>
                </div>

                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;font-size:13px;">
                    <label style="display:flex;align-items:center;gap:7px;cursor:pointer;color:#475569;font-weight:500;">
                        <input type="checkbox" name="remember"> Keep me signed in
                    </label>
                    <a href="{{ route('home') }}" style="font-weight:700;">&larr; Back to Site</a>
                </div>

                <button type="submit" class="btn btn-orange" style="width:100%;padding:12.5px;font-size:15px;">
                    Sign In to Command Center
                </button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
