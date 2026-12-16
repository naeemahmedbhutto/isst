<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISS — Login | Inspection Surveillance Safety Technical</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/sts-logo.svg') }}?v=2">
    <link rel="stylesheet" href="{{ asset('css/sts.css') }}">
</head>
<body class="login-page">
    <div class="login-card">
        <div class="login-header" style="text-align: center;">
            <div style="text-align: center; margin-bottom: 10px;">
                <img src="{{ asset('images/sts-logo.svg') }}?v=2" alt="ISS — INSPECTION SURVEILLANCE SAFETY TECHNICAL Logo" style="height: 74px; width: auto; filter: drop-shadow(0 4px 8px rgba(0,0,0,0.3));">
            </div>
            <span class="brand-badge">ISS PORTAL</span>
            <h1 style="font-size: 14px; line-height: 1.4; margin-top: 6px; letter-spacing: 0.4px;">
                INSPECTION SURVEILLANCE SAFETY TECHNICAL CO. FOR INSPECTION
            </h1>
            <p style="font-size: 11.5px; color: #CBD5E1; margin-top: 4px;">
                CR No: 7055544238 &bull; Wadi Laban, Makkah Road, Riyadh
            </p>
        </div>

        <div class="login-body">
            <h2 style="font-size: 18px; color: var(--sts-navy); margin-bottom: 16px;">Staff Sign In</h2>

            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" style="display: flex; flex-direction: column; gap: 15px;">
                @csrf
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email', 'adnanmanager18@gmail.com') }}" required autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required placeholder="Enter your password">
                </div>

                <div style="display: flex; align-items: center; gap: 8px; font-size: 13px;">
                    <input type="checkbox" id="remember" name="remember" style="width: auto;">
                    <label for="remember" style="font-weight: 500;">Keep me signed in</label>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 11px;">
                    Sign In to Dashboard
                </button>
            </form>

            <!--<div style="margin-top: 18px; padding-top: 14px; border-top: 1px solid var(--sts-border); font-size: 12px; color: var(--sts-muted);">-->
            <!--    <strong>Default Manager Login (after seeding):</strong><br>-->
            <!--    Email: <code>adnanmanager18@gmail.com</code><br>-->
            <!--    Password: <code>password123</code>-->
            <!--</div>-->
        </div>
    </div>
</body>
</html>
