<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISS — Verification {{ $inspection->reference_no }} | INSPECTION SURVEILLANCE SAFETY TECHNICAL</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/sts-logo.svg') }}?v=2">
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Arial, sans-serif;
            background-color: #E2E8F0;
            color: #1E293B;
            min-height: 100vh;
            padding: 24px 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .verification-card {
            background: #FFFFFF;
            width: 100%;
            max-width: 860px;
            border-radius: 8px;
            box-shadow: 0 10px 25px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            padding: 24px 28px 28px;
            border: 1px solid #CBD5E1;
        }

        .company-banner {
            background: #1B2845;
            color: #FFFFFF;
            border-bottom: 3px solid #D99B16;
            border-radius: 6px;
            padding: 8px 14px;
            margin-bottom: 14px;
            text-align: center;
            direction: ltr;
        }
        .company-banner .co-en {
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0.5px;
            color: #FFFFFF;
        }
        .company-banner .co-ar {
            font-size: 12px;
            font-weight: 700;
            color: #FCD34D;
            margin-top: 2px;
        }

        /* TOP HEADER */
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 12px;
            border-bottom: 2px solid #1B2845;
        }

        .header-logo img {
            width: 74px;
            height: 74px;
            object-fit: contain;
            display: block;
        }

        .header-title {
            color: #1B2845;
            font-size: 28px;
            font-weight: 800;
            text-align: center;
            letter-spacing: -0.3px;
            font-family: Tahoma, 'Segoe UI', Arial, sans-serif;
        }
        .header-subtitle {
            font-size: 12px;
            font-weight: 700;
            color: #475569;
            margin-top: 3px;
            direction: ltr;
        }

        .header-qr img {
            width: 72px;
            height: 72px;
            display: block;
            border: 1px solid #E2E8F0;
            border-radius: 4px;
        }

        /* STAMP & VALID STATUS SECTION */
        .stamp-validation-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 16px 0 12px;
            margin-top: 10px;
            text-align: center;
        }

        .stamp-svg-box {
            width: 140px;
            height: 140px;
            margin-bottom: 12px;
            filter: drop-shadow(0 4px 10px rgba(46, 125, 86, 0.2));
        }

        .valid-meta-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            font-size: 14px;
            color: #334155;
            flex-wrap: wrap;
            direction: ltr;
        }

        .valid-meta-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
        }

        .valid-meta-item strong {
            color: #0F172A;
            font-weight: 800;
        }

        .valid-meta-item .highlight-date {
            color: #1E7E4A;
            font-weight: 800;
            background: #E8F5E9;
            padding: 2px 10px;
            border-radius: 4px;
            border: 1px solid #C8E6C9;
        }

        /* 2-COLUMN GRID */
        .card-body-grid {
            display: grid;
            grid-template-columns: 58% 38%;
            gap: 4%;
            margin-top: 18px;
            align-items: start;
            direction: ltr;
        }

        .details-table {
            width: 100%;
            border-collapse: collapse;
        }

        .details-table tr {
            border-bottom: 1px solid #CBD5E1;
        }

        .details-table td {
            padding: 8px 4px;
            font-size: 13px;
            vertical-align: middle;
        }

        .col-en-label {
            width: 32%;
            text-align: left;
            font-weight: 600;
            color: #334155;
            direction: ltr;
        }

        .col-value {
            width: 44%;
            text-align: center;
            font-weight: 700;
            color: #0F172A;
            direction: ltr;
        }

        .col-ar-label {
            width: 24%;
            text-align: right;
            font-weight: 600;
            color: #334155;
            direction: rtl;
            font-family: Tahoma, Arial, sans-serif;
        }

        /* RIGHT COLUMN: EQUIPMENT PHOTO CARD */
        .equipment-card {
            border: 1.5px solid #1B2845;
            border-radius: 4px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            background: #FFFFFF;
        }

        .equipment-photo-wrap {
            padding: 6px;
            text-align: center;
            background: #F8FAFC;
            min-height: 180px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .equipment-photo-wrap img {
            max-width: 100%;
            max-height: 200px;
            object-fit: cover;
            border-radius: 2px;
            display: block;
        }

        .equipment-type-header {
            background: #1B2845;
            color: #FFFFFF;
            font-size: 12.5px;
            font-weight: 800;
            text-align: center;
            padding: 6px 8px;
            letter-spacing: 0.3px;
        }

        .equipment-type-title {
            padding: 12px 8px;
            text-align: center;
            color: #B91C1C;
            font-size: 20px;
            font-weight: 800;
            font-family: Tahoma, 'Segoe UI', Arial, sans-serif;
            background: #FFFFFF;
            direction: rtl;
        }

        /* OFFICIAL STAMP & SIGNATURE STRIP */
        .official-auth-strip {
            margin-top: 18px;
            padding: 12px 18px;
            background: #F8FAFC;
            border: 1px solid #CBD5E1;
            border-radius: 6px;
            display: flex;
            justify-content: space-around;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            direction: ltr;
        }
        .official-auth-box {
            text-align: center;
        }
        .official-auth-box .lbl {
            font-size: 11px;
            font-weight: 700;
            color: #475569;
            margin-bottom: 4px;
        }
        .official-auth-box img.stamp {
            height: 82px;
            width: auto;
            object-fit: contain;
        }
        .official-auth-box img.sig {
            height: 64px;
            width: auto;
            object-fit: contain;
        }

        /* ACTIONS & PDF DOWNLOAD BAR */
        .card-actions {
            margin-top: 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            direction: rtl;
        }

        .btn-pdf {
            background: #1B2845;
            color: #FFFFFF;
            text-decoration: none;
            padding: 12px 28px;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 10px rgba(27, 40, 69, 0.3);
            transition: all 0.2s ease;
        }

        .btn-pdf:hover {
            background: #0F172A;
            transform: translateY(-1px);
        }

        .verified-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #15803D;
            font-size: 13px;
            font-weight: 700;
            background: #DCFCE7;
            padding: 6px 16px;
            border-radius: 20px;
            border: 1px solid #BBF7D0;
            direction: ltr;
            text-align: center;
        }
        .verified-badge.is-warn {
            color: #B45309;
            background: #FEF3C7;
            border-color: #FDE68A;
        }
        .verified-badge.is-fail {
            color: #B91C1C;
            background: #FEE2E2;
            border-color: #FECACA;
        }

        .card-footer-org {
            margin-top: 16px;
            padding-top: 12px;
            border-top: 1px solid #E2E8F0;
            text-align: center;
            font-size: 11.5px;
            color: #475569;
            direction: ltr;
        }

        @media (max-width: 768px) {
            .card-body-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            .header-title {
                font-size: 22px;
            }
            .equipment-card {
                order: -1;
            }
        }
    </style>
</head>
<body>

    @php
        $ovStatus = $inspection->overall_status ?? 'Passed';
        $stampColor = $ovStatus === 'Failed' ? '#DC2626' : ($ovStatus === 'Conditional' ? '#D97706' : '#3E8B68');
        $stampFill  = $ovStatus === 'Failed' ? '#DC2626' : ($ovStatus === 'Conditional' ? '#D97706' : '#4D9A75');
        $stampWord  = $ovStatus === 'Failed' ? 'UNSAFE' : ($ovStatus === 'Conditional' ? 'CONDITIONAL' : 'VALID');
        $stampFont  = $ovStatus === 'Conditional' ? '22' : '32';
    @endphp

    <div class="verification-card">
        <div class="company-banner">
            <div class="co-en">INSPECTION SURVEILLANCE SAFETY TECHNICAL CO. FOR INSPECTION</div>
            <div class="co-ar">شركة المراقبة والسلامة الفنية للفحص — سجل تجاري: 7055544238</div>
        </div>

        {{-- TOP HEADER (LOGO | TITLE | QR) --}}
        <div class="card-header">
            <div class="header-logo">
                <img src="{{ asset('images/sts-logo.svg') }}?v=2" alt="ISS — INSPECTION SURVEILLANCE SAFETY TECHNICAL Logo">
            </div>

            <div style="text-align: center;">
                <div class="header-title">تفاصيل لعبة</div>
                <div class="header-subtitle">INSPECTION SURVEILLANCE SAFETY TECHNICAL — Verification</div>
            </div>

            <div class="header-qr">
                <img src="{{ \App\Services\QRCodeService::pngDataUri(route('inspections.verify', $inspection->id)) }}" alt="QR Code">
            </div>
        </div>

        {{-- VALIDATION STAMP & STATUS BADGE SECTION --}}
        <div class="stamp-validation-wrap">
            <div class="stamp-svg-box">
                <svg viewBox="0 0 200 200" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <path id="circleTopArc" d="M 28 100 A 72 72 0 0 1 172 100" />
                        <path id="circleBottomArc" d="M 172 100 A 72 72 0 0 1 28 100" />
                    </defs>

                    <circle cx="100" cy="100" r="92" stroke="{{ $stampColor }}" stroke-width="5" fill="none" />
                    <circle cx="100" cy="100" r="84" stroke="{{ $stampColor }}" stroke-width="2" fill="none" />
                    <circle cx="100" cy="100" r="60" stroke="{{ $stampColor }}" stroke-width="1.8" stroke-dasharray="3 3" fill="none" />
                    <circle cx="100" cy="100" r="54" stroke="{{ $stampColor }}" stroke-width="1.2" fill="none" />

                    <text fill="{{ $stampColor }}" font-size="16" font-weight="900" font-family="'Segoe UI', Arial, sans-serif" letter-spacing="2">
                        <textPath href="#circleTopArc" startOffset="50%" text-anchor="middle">
                            &#9733; ISS &#9733; {{ $stampWord }} &#9733;
                        </textPath>
                    </text>

                    <text fill="{{ $stampColor }}" font-size="14" font-weight="900" font-family="'Segoe UI', Arial, sans-serif" letter-spacing="1.5">
                        <textPath href="#circleBottomArc" startOffset="50%" text-anchor="middle">
                            ISS INSPECTION KSA
                        </textPath>
                    </text>

                    <g transform="rotate(-15 100 100)">
                        <rect x="8" y="74" width="184" height="52" rx="14" fill="#FFFFFF" stroke="{{ $stampColor }}" stroke-width="3" />
                        <rect x="12" y="78" width="176" height="44" rx="10" fill="{{ $stampFill }}" />
                        <text x="100" y="110" fill="#FFFFFF" font-size="{{ $stampFont }}" font-weight="900" font-family="'Arial Black', Impact, sans-serif" text-anchor="middle" letter-spacing="2">{{ $stampWord }}</text>
                    </g>
                </svg>
            </div>

            <div class="valid-meta-row">
                @if(!empty($inspection->permit_number))
                    <div class="valid-meta-item">
                        <span>Permit No:</span>
                        <strong>{{ $inspection->permit_number }}</strong>
                    </div>
                @endif
                <div class="valid-meta-item">
                    <span>صلاحية الفحص / Validity Date:</span>
                    <span class="highlight-date">
                        {{ $inspection->validity_date ?: (optional($inspection->next_inspection_date)->format('d / m / Y') ?: '—') }}
                    </span>
                </div>
            </div>
        </div>

        {{-- 2-COLUMN BODY GRID --}}
        <div class="card-body-grid">
            <div>
                <table class="details-table">
                    <tr>
                        <td class="col-en-label">Certificate No.</td>
                        <td class="col-value">{{ $inspection->reference_no }}</td>
                        <td class="col-ar-label">رقم الشهادة</td>
                    </tr>
                    <tr>
                        <td class="col-en-label">Manufacturer</td>
                        <td class="col-value">{{ $inspection->manufacturer_name_address ?: '—' }}</td>
                        <td class="col-ar-label">الشركة المصنعة</td>
                    </tr>
                    <tr>
                        <td class="col-en-label">Serial No.</td>
                        <td class="col-value">{{ $inspection->serial_number ?: '—' }}</td>
                        <td class="col-ar-label">الرقم التسلسلي</td>
                    </tr>
                    <tr>
                        <td class="col-en-label">Date of Production</td>
                        <td class="col-value">{{ $inspection->date_of_manufacture ?: '—' }}</td>
                        <td class="col-ar-label">تاريخ الإنتاج</td>
                    </tr>
                    <tr>
                        <td class="col-en-label">Number of Riders</td>
                        <td class="col-value">{{ $inspection->maximum_users ?: '—' }}</td>
                        <td class="col-ar-label">عدد الركاب</td>
                    </tr>
                    <tr>
                        <td class="col-en-label">Date Inspected</td>
                        <td class="col-value">
                            @if($inspection->inspection_date)
                                {{ $inspection->inspection_date->format('d / m / Y') }}
                            @elseif($inspection->examination_date)
                                {{ $inspection->examination_date->format('d / m / Y') }}
                            @else
                                —
                            @endif
                        </td>
                        <td class="col-ar-label">تاريخ الفحص</td>
                    </tr>
                    <tr>
                        <td class="col-en-label">Inspection Expiry Date</td>
                        <td class="col-value">
                            @if($inspection->next_inspection_date)
                                {{ $inspection->next_inspection_date->format('d / m / Y') }}
                            @elseif($inspection->validity_date)
                                {{ $inspection->validity_date }}
                            @else
                                —
                            @endif
                        </td>
                        <td class="col-ar-label">انتهاء صلاحية الفحص</td>
                    </tr>
                    <tr>
                        <td class="col-en-label">Customer Name</td>
                        <td class="col-value">
                            @php
                                $cust = $inspection->applicant_name_address ?: $inspection->client_name;
                                if (str_contains((string) $cust, '/')) {
                                    $parts = explode('/', $cust, 2);
                                    $custName = trim($parts[0]);
                                } else {
                                    $custName = $cust;
                                }
                            @endphp
                            {{ $custName ?: '—' }}
                        </td>
                        <td class="col-ar-label">اسم العميل</td>
                    </tr>
                </table>
            </div>

            <div>
                <div class="equipment-card">
                    <div class="equipment-photo-wrap">
                        @if($inspection->device_photo && is_file(public_path($inspection->device_photo)))
                            <img src="{{ asset($inspection->device_photo) }}" alt="Equipment Photo">
                        @else
                            <img src="{{ asset('images/inflatable_sample.jpg') }}" alt="Equipment Photo">
                        @endif
                    </div>
                    <div class="equipment-type-header">
                        {{ $inspection->equipment_type_header ?: ($inspection->structured_checklist['general']['equipment_type_header'] ?? 'Amusement Ride / لعبة ترفيهية') }}
                    </div>
                    <div class="equipment-type-title">
                        {{ $inspection->amusement_device_type ?: ($inspection->equipment_name ?: 'Amusement Ride') }}
                    </div>
                </div>
            </div>
        </div>

        {{-- OFFICIAL COMPANY STAMP & SIGNATURE --}}
        <div class="official-auth-strip">
            <div class="official-auth-box">
                <div class="lbl">Official Stamp / الختم الرسمي</div>
                <img src="{{ asset('images/official-stamp.png') }}" alt="Official Stamp" class="stamp">
            </div>
            <div class="official-auth-box">
                <div class="lbl">Authorized Signature / التوقيع المعتمد</div>
                <img src="{{ asset('images/official-signature.png') }}" alt="Authorized Signature" class="sig">
            </div>
        </div>

        {{-- ACTIONS & DOWNLOAD PDF OPTION --}}
        <div class="card-actions">
            <a href="{{ route('inspections.print', $inspection) }}?download=1" target="_blank" class="btn-pdf">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                    <polyline points="7 10 12 15 17 10"/>
                    <line x1="12" y1="15" x2="12" y2="3"/>
                </svg>
                تحميل / طباعة شهادة الفحص وقائمة التحقق بصيغة PDF (Download Certificate)
            </a>

            <div class="verified-badge {{ $ovStatus === 'Failed' ? 'is-fail' : ($ovStatus === 'Conditional' ? 'is-warn' : '') }}">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
                INSPECTION SURVEILLANCE SAFETY TECHNICAL CO. FOR INSPECTION — Official Certificate ({{ $ovStatus }})
            </div>
        </div>

        <div class="card-footer-org">
            <strong>INSPECTION SURVEILLANCE SAFETY TECHNICAL CO. FOR INSPECTION</strong> &bull; CR No: 7055544238 &bull; Wadi Laban, Makkah Road, Riyadh, KSA
        </div>
    </div>

</body>
</html>
