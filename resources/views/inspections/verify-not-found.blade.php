<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISS — Certificate Not Found | INSPECTION SURVEILLANCE SAFETY TECHNICAL</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/sts-logo.svg') }}?v=2">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Arial, sans-serif;
            background: #E2E8F0;
            color: #1E293B;
            min-height: 100vh;
            margin: 0;
            padding: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .box {
            max-width: 540px;
            width: 100%;
            background: #FFFFFF;
            border: 1px solid #CBD5E1;
            border-radius: 10px;
            padding: 28px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
        }
        .badge {
            display: inline-block;
            background: #FEE2E2;
            color: #B91C1C;
            font-weight: 800;
            padding: 6px 16px;
            border-radius: 999px;
            font-size: 13px;
            margin: 14px 0;
        }
        h1 { font-size: 20px; color: #1B2845; margin: 10px 0 6px; }
        p { font-size: 14px; color: #475569; line-height: 1.5; }
    </style>
</head>
<body>
    <div class="box">
        <img src="{{ asset('images/sts-logo.svg') }}?v=2" alt="ISS Logo" style="height: 68px; width: auto;">
        <div style="font-size: 12px; font-weight: 800; color: #1B2845; margin-top: 8px;">
            INSPECTION SURVEILLANCE SAFETY TECHNICAL CO. FOR INSPECTION
        </div>
        <div class="badge">Certificate Not Found / الشهادة غير موجودة</div>
        <h1>Verification Record Unavailable</h1>
        <p>
            No inspection certificate matching
            <strong>{{ $identifier ?: 'the provided QR reference' }}</strong>
            was found in our records.
        </p>
        <p style="font-size: 12px; color: #64748B; margin-top: 14px;">
            CR No: 7055544238 &bull; Riyadh, Kingdom of Saudi Arabia
        </p>
    </div>
</body>
</html>
