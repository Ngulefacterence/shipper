<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — {{ config('company.name') }}</title>
    <link rel="icon" href="{{ asset('assets/images/logo.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin-body">
<div class="login-page">
    <div class="login-card">
        <div style="text-align:center;margin-bottom:24px;">
            <img src="{{ asset('assets/images/logo.svg') }}" alt="{{ config('company.name') }}" style="height:46px;margin-bottom:12px;">
            <h1 style="margin:0 0 4px;font-size:21px;color:#091f38;">{{ config('company.name') }}</h1>
            <p style="margin:0;font-size:13px;color:#64748b;">Operations &amp; Tracking Administration Portal</p>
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
                <label style="display:flex;align-items:center;gap:7px;cursor:pointer;color:#475569;">
                    <input type="checkbox" name="remember"> Keep me signed in
                </label>
                <a href="{{ route('home') }}" style="color:#4f8bb2;font-weight:600;">Back to Site</a>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;padding:12px;font-size:15px;">
                Sign In to Dashboard
            </button>
        </form>

        <div style="margin-top:24px;padding-top:16px;border-top:1px solid #e2e8f0;text-align:center;font-size:11.5px;color:#64748b;">
            <div>Original Broker Authority: {{ config('company.broker_authority_date') }} &bull; USDOT: {{ config('company.usdot_registration_date') }}</div>
            <div style="margin-top:3px;">Official Line: {{ config('company.phone') }}</div>
        </div>
    </div>
</div>
</body>
</html>

