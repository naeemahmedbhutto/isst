<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISS — Certificate {{ $inspection->reference_no }} | INSPECTION SURVEILLANCE SAFETY TECHNICAL</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/sts-logo.svg') }}?v=2">
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, "Helvetica Neue", Helvetica, sans-serif;
            color: #000000;
            background: #4B5563;
            line-height: 1.25;
            -webkit-font-smoothing: antialiased;
        }

        /* SCREEN TOOLBAR */
        .toolbar {
            max-width: 210mm;
            margin: 16px auto;
            padding: 10px 16px;
            background: #1B2845;
            border-bottom: 3px solid #D99B16;
            border-radius: 8px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.25);
            color: #F3F4F6;
        }

        .toolbar .btn {
            padding: 7px 14px;
            font-size: 12.5px;
            font-weight: 700;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 1px solid transparent;
        }

        .toolbar .btn-print { background: #D99B16; color: #121B30; }
        .toolbar .btn-print:hover { background: #EAB308; }
        .toolbar .btn-mode { background: #334155; color: #E2E8F0; border-color: #475569; }
        .toolbar .btn-mode.is-active { background: #0F3A78; color: #FFFFFF; border-color: #D99B16; }
        .toolbar .btn-back { background: #374151; color: #F3F4F6; border-color: #4B5563; }

        /* A4 PAGE CONTAINER */
        .a4-page {
            width: 210mm;
            min-height: 297mm;
            padding: 10mm 13mm 10mm 13mm;
            margin: 0 auto 20px;
            background: #FFFFFF;
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .a4-page.is-hidden-mode {
            display: none !important;
        }

        /* HEADER SECTION */
        .header-wrap {
            display: grid;
            grid-template-columns: 38% 24% 38%;
            align-items: start;
            margin-bottom: 4px;
        }

        .header-left {
            font-size: 8.6px;
            line-height: 1.35;
            color: #000;
        }
        .header-left .company-name-en {
            font-size: 10.5px;
            font-weight: 800;
            color: #1B2845;
            margin-bottom: 2px;
            letter-spacing: -0.1px;
        }

        .header-qr {
            margin-top: 5px;
        }
        .header-qr img {
            width: 68px;
            height: 68px;
            display: block;
            object-fit: contain;
        }

        .header-center {
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
        }
        .header-center img.logo {
            width: 82px;
            height: 82px;
            object-fit: contain;
        }
        .sts-slogan {
            font-size: 9px;
            font-weight: 700;
            color: #0F3A78;
            line-height: 1.25;
            margin-top: 4px;
        }
        .sts-brand {
            font-size: 10px;
            font-weight: 800;
            color: #1B2845;
            margin-top: 2px;
            line-height: 1.2;
        }

        .header-right {
            text-align: right;
            direction: rtl;
            font-family: Tahoma, Arial, sans-serif;
            font-size: 8.8px;
            line-height: 1.35;
            color: #000;
        }
        .header-right .company-name-ar {
            font-size: 12px;
            font-weight: 800;
            color: #1B2845;
            margin-bottom: 2px;
        }

        .cert-box-container {
            margin-top: 6px;
            display: inline-block;
            width: 100%;
            border: 1px solid #000;
            direction: ltr;
            text-align: center;
        }
        .cert-box-header {
            background: #BFBFBF;
            padding: 2px 4px;
            font-size: 8.5px;
            font-weight: 700;
            letter-spacing: 0.4px;
            border-bottom: 1px solid #000;
        }
        .cert-box-body {
            background: #E6E6E6;
            padding: 4px;
            font-size: 10.5px;
            font-weight: 800;
            color: #000;
        }

        /* CONTINUATION / CHECKLIST LETTERHEAD BAR */
        .chk-letterhead {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #1B2845;
            padding-bottom: 5px;
            margin-bottom: 6px;
        }
        .chk-lh-left {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .chk-lh-left img {
            width: 38px;
            height: 38px;
            object-fit: contain;
        }
        .chk-lh-org {
            font-size: 10.5px;
            font-weight: 800;
            color: #1B2845;
            letter-spacing: 0.2px;
        }
        .chk-lh-sub {
            font-size: 8px;
            color: #475569;
        }
        .chk-lh-right {
            text-align: right;
            font-size: 8.2px;
            color: #1B2845;
            line-height: 1.3;
        }

        /* RED CERTIFICATE NUMBER BAR */
        .red-cert-bar {
            color: #990000;
            font-weight: 800;
            font-size: 11px;
            margin: 4px 0;
        }

        /* CERTIFICATE MAIN TITLE */
        .cert-main-title {
            text-align: center;
            font-size: 13px;
            font-weight: 800;
            line-height: 1.3;
            margin: 5px 0 8px;
            text-transform: uppercase;
            color: #1B2845;
        }

        /* PAGE 1 GRID TABLE */
        .exam-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #000;
            margin-bottom: 6px;
        }
        .exam-table td {
            border: 1px solid #000;
            padding: 4px 6px;
            vertical-align: top;
            font-size: 9.5px;
            position: relative;
        }

        .cell-label {
            font-size: 8px;
            color: #222;
            display: block;
            margin-bottom: 2px;
            font-weight: normal;
        }
        .cell-label-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 8px;
            color: #222;
        }
        .cell-label-flex .ar-label {
            font-family: Tahoma, Arial, sans-serif;
            font-size: 9px;
            font-weight: 700;
            direction: rtl;
        }
        .cell-val-centered {
            text-align: center;
            font-weight: 700;
            font-size: 10.5px;
            margin-top: 2px;
            min-height: 14px;
        }
        .cell-val-lg-center {
            text-align: center;
            font-weight: 800;
            font-size: 12px;
            margin-top: 3px;
            min-height: 16px;
        }

        .permit-val {
            text-align: center;
            font-weight: 800;
            font-size: 12px;
            margin: 6px auto 0;
            border-bottom: 1px solid #555;
            display: inline-block;
            width: 80%;
            min-height: 16px;
        }

        .specs-text {
            font-size: 8.8px;
            line-height: 1.4;
            white-space: pre-line;
            font-weight: 600;
            color: #111;
            padding-top: 2px;
            min-height: 95px;
        }

        .photo-box {
            text-align: center;
            padding: 3px;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 130px;
        }
        .photo-box img {
            max-height: 130px;
            max-width: 100%;
            object-fit: cover;
            border: 1px solid #999;
        }

        .defects-cell {
            height: 68px;
            position: relative;
        }
        .defects-center-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 13px;
            font-weight: 800;
        }
        .validity-bottom-right {
            position: absolute;
            bottom: 4px;
            right: 8px;
            font-size: 9.5px;
            font-weight: 700;
        }

        .page-legal-disclaimer {
            font-size: 7.2px;
            line-height: 1.25;
            color: #222;
            text-align: justify;
            margin-top: 4px;
            padding-top: 2px;
        }

        .page-footer-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 8px;
            font-weight: 600;
            color: #1B2845;
            margin-top: 5px;
            padding-top: 4px;
            border-top: 1px solid #CBD5E1;
        }

        /* CHECKLIST TABLES */
        .checklist-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #000;
            margin-bottom: 6px;
        }
        .checklist-table th {
            border: 1px solid #000;
            background: #E2E8F0;
            padding: 3px 5px;
            font-size: 8px;
            font-weight: 800;
            text-transform: uppercase;
            color: #1B2845;
        }
        .checklist-table td {
            border: 1px solid #000;
            padding: 2px 5px;
            font-size: 8px;
            line-height: 1.22;
        }
        .checklist-table td.col-finding {
            text-align: center;
            font-weight: 700;
            font-size: 8.5px;
        }

        .el-sec-banner {
            background: #1B2845;
            color: #FFFFFF;
            padding: 3px 7px;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 0.3px;
            margin-top: 5px;
            border: 1px solid #1B2845;
        }

        .el-chk-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
        }
        .el-chk-table th,
        .el-chk-table td {
            border: 1px solid #334155;
            padding: 2px 4px;
            font-size: 7.7px;
            line-height: 1.22;
        }
        .el-chk-table th {
            background: #F1F5F9;
            font-weight: 800;
            color: #1B2845;
            text-align: left;
        }
        .el-chk-table td.center,
        .el-chk-table th.center {
            text-align: center;
        }
        .el-tick {
            font-weight: 900;
            font-size: 9px;
        }
        .el-tick-ok { color: #15803D; }
        .el-tick-ng { color: #DC2626; }
        .el-tick-na { color: #475569; }

        .el-meta-grid {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
        }
        .el-meta-grid td {
            border: 1px solid #334155;
            padding: 2.5px 6px;
            font-size: 8px;
        }
        .el-meta-grid td.lbl {
            background: #F1F5F9;
            font-weight: 700;
            color: #1B2845;
            width: 22%;
        }

        .cert-declaration-text {
            font-size: 9px;
            line-height: 1.35;
            text-align: justify;
            margin: 6px 0 8px;
            color: #000;
        }

        .sig-block-grid {
            display: grid;
            grid-template-columns: 35% 30% 35%;
            align-items: start;
            margin: 6px 0 8px;
        }
        .sig-col {
            font-size: 9px;
            line-height: 1.3;
        }
        .sig-col-center { text-align: center; }
        .sig-title-bold { font-weight: 800; font-size: 9.5px; }
        .sig-name-bold { font-weight: 800; font-style: italic; font-size: 10.5px; margin-top: 2px; }
        .sig-role { font-size: 9px; color: #222; margin-top: 1px; }

        .sig-empty-space {
            height: 80px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .sig-img {
            max-height: 68px;
            max-width: 115px;
            object-fit: contain;
            display: block;
            margin: 0 auto;
        }
        .stamp-img {
            max-height: 92px;
            max-width: 92px;
            object-fit: contain;
            display: block;
            margin: 0 auto;
        }

        .liability-paragraph {
            font-size: 7.2px;
            line-height: 1.25;
            color: #222;
            text-align: justify;
            margin-top: 6px;
        }

        .result-box-row {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 6px;
            margin: 6px 0;
        }
        .result-opt {
            border: 1px solid #334155;
            padding: 5px 8px;
            font-size: 8px;
            display: flex;
            align-items: flex-start;
            gap: 6px;
        }
        .result-opt.is-checked {
            background: #F0FDF4;
            border-color: #15803D;
            font-weight: 700;
        }

        @page {
            size: A4 portrait;
            margin: 7mm 11mm 7mm 11mm;
        }

        @media print {
            body {
                background: #FFFFFF !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            .no-print {
                display: none !important;
            }
            .a4-page {
                width: 100% !important;
                min-height: auto !important;
                height: auto !important;
                margin: 0 !important;
                padding: 0 !important;
                box-shadow: none !important;
                page-break-after: always !important;
                break-after: page !important;
            }
            .a4-page.is-last-visible {
                page-break-after: avoid !important;
                break-after: auto !important;
            }
            tr {
                page-break-inside: avoid;
                break-inside: avoid;
            }
        }
    </style>
</head>
<body>

    @php
        $isElectrical = $inspection->isElectricalRide();
        $mode = request()->query('mode', 'all');
        if (!in_array($mode, ['all', 'cert', 'checklist'], true) || !$isElectrical) {
            $mode = $isElectrical ? 'all' : 'cert';
        }

        $elMeta = $electricalData['meta'] ?? [];
        $elGen  = $electricalData['general'] ?? [];
        $elSectionsData = $electricalData['sections'] ?? [];
        $elMeasurements = $electricalData['measurements'] ?? [];
        $elInstruments  = $electricalData['instruments'] ?? [];
        $elNonConfs     = $electricalData['non_conformities'] ?? [];
        $elResult       = $electricalData['result'] ?? [];
        $elDecl         = $electricalData['declaration'] ?? [];
        $docNo = $inspection->document_no ?: ($elMeta['document_no'] ?? 'ISST-CHK-EL-001');
        $totalPages = $isElectrical ? 6 : 2;
    @endphp

    {{-- SCREEN TOOLBAR --}}
    <div class="toolbar no-print">
        <div>
            <strong>INSPECTION SURVEILLANCE SAFETY TECHNICAL</strong>
            <span style="font-size: 12px; color: #CBD5E1; margin-left: 8px;">Ref: {{ $inspection->reference_no }}</span>
        </div>
        <div style="display: flex; flex-wrap: wrap; gap: 6px; align-items: center;">
            @if($isElectrical)
                <button type="button" class="btn btn-mode {{ $mode === 'all' ? 'is-active' : '' }}" onclick="setPrintMode('all')">Full Report (6 Pages)</button>
                <button type="button" class="btn btn-mode {{ $mode === 'cert' ? 'is-active' : '' }}" onclick="setPrintMode('cert')">Certificate (2 Pages)</button>
                <button type="button" class="btn btn-mode {{ $mode === 'checklist' ? 'is-active' : '' }}" onclick="setPrintMode('checklist')">Checklist Only (4 Pages)</button>
            @endif
            <a href="{{ route('inspections.show', $inspection) }}" class="btn btn-back">&larr; Back</a>
            <button onclick="window.print()" class="btn btn-print">&#128438; Print / Save as PDF</button>
        </div>
    </div>

    {{-- ========================================================
         PAGE 1: CERTIFICATE OF THOROUGH EXAMINATION
         ======================================================== --}}
    <div class="a4-page page-cert {{ $mode === 'checklist' ? 'is-hidden-mode' : '' }}">
        <div>
            <div class="header-wrap">
                <div class="header-left">
                    <div class="company-name-en">INSPECTION SURVEILLANCE SAFETY TECHNICAL CO. FOR INSPECTION</div>
                    <div>Wadi Laban, Makkah Road, Office No. 1, First Floor, Riyadh, Kingdom of Saudi Arabia.</div>
                    <div>Telephone: +966 59 247 2531 / +966 53 007 2322</div>
                    <div>CR Number: 7055544238</div>
                    <div>Email: adnanmanager18@gmail.com</div>

                    <div class="header-qr">
                        <img src="{{ \App\Services\QRCodeService::pngDataUri(route('inspections.verify', $inspection->id)) }}" alt="QR Code">
                    </div>
                </div>

                <div class="header-center">
                    <img src="{{ asset('images/sts-logo.svg') }}?v=2" alt="INSPECTION SURVEILLANCE SAFETY TECHNICAL Logo" class="logo">
                    <div class="sts-slogan">
                        Safety. Reliability. Excellence.<br>
                        <span lang="ar" dir="rtl">السلامة. الموثوقية. التميز.</span>
                    </div>
                    <div class="sts-brand">
                        INSPECTION SURVEILLANCE<br>SAFETY TECHNICAL
                    </div>
                </div>

                <div class="header-right" lang="ar" dir="rtl">
                    <div class="company-name-ar">شركة المراقبة والسلامة الفنية للفحص</div>
                    <div>وادي لبن، طريق مكة، مكتب رقم ١، الدور الأول، الرياض، المملكة العربية السعودية.</div>
                    <div>الهاتف: <bdi dir="ltr">+966 59 247 2531 / +966 53 007 2322</bdi></div>
                    <div>السجل التجاري: <bdi dir="ltr">7055544238</bdi></div>
                    <div>البريد الإلكتروني: <bdi dir="ltr">adnanmanager18@gmail.com</bdi></div>

                    <div class="cert-box-container">
                        <div class="cert-box-header" lang="en">
                            CERTIFICATE NO. <span aria-hidden="true">/</span> <span lang="ar" dir="rtl">رقم الشهادة</span>
                        </div>
                        <div class="cert-box-body" dir="ltr">{{ $inspection->reference_no }}</div>
                    </div>
                </div>
            </div>

            <div class="red-cert-bar">
                Certificate No.: {{ $inspection->reference_no }}
            </div>

            <div class="cert-main-title">
                {!! nl2br(e($inspection->certificate_title ?? "CERTIFICATE OF THOROUGH EXAMINATION\nOF AN AMUSEMENT RIDE / DEVICE")) !!}
            </div>

            <table class="exam-table">
                <tr>
                    <td style="width: 55%;">
                        <div class="cell-label-flex">
                            <span>Device / Ride location</span>
                            @if(str_contains($inspection->device_location ?? '', '/'))
                                @php $locParts = explode('/', $inspection->device_location, 2); @endphp
                                <span class="ar-label">{{ trim($locParts[0]) }}</span>
                            @endif
                        </div>
                        <div style="margin-top: 8px; font-weight: 700; font-size: 11px;">
                            @if(str_contains($inspection->device_location ?? '', '/'))
                                {{ trim($locParts[1] ?? '') }}
                            @else
                                {{ $inspection->device_location }}
                            @endif
                        </div>
                    </td>
                    <td style="width: 45%; text-align: center;">
                        <span class="cell-label" style="text-align: left;">Permit number</span>
                        <div class="permit-val">{{ $inspection->permit_number }}</div>
                    </td>
                </tr>

                <tr>
                    <td colspan="2" style="text-align: center; padding: 6px;">
                        <span class="cell-label" style="text-align: left;">Name and address of applicant / establishment (as provided)</span>
                        @if(str_contains($inspection->applicant_name_address ?? '', '/'))
                            @php $appParts = explode('/', $inspection->applicant_name_address, 2); @endphp
                            <div style="font-family: Tahoma, Arial, sans-serif; font-size: 13px; font-weight: 800; direction: rtl; margin-top: 2px;">
                                {{ trim($appParts[0]) }}
                            </div>
                            <div class="cell-val-lg-center">{{ trim($appParts[1] ?? '') }}</div>
                        @else
                            <div class="cell-val-lg-center">{{ $inspection->applicant_name_address }}</div>
                        @endif
                    </td>
                </tr>

                <tr>
                    <td>
                        <span class="cell-label">Name and address of manufacturer</span>
                        <div class="cell-val-centered" style="margin-top: 6px;">{{ $inspection->manufacturer_name_address }}</div>
                    </td>
                    <td>
                        <span class="cell-label">Date of thorough examination</span>
                        <div class="cell-val-centered" style="font-size: 12px; margin-top: 6px;">
                            {{ optional($inspection->examination_date ?? $inspection->inspection_date)->format('Y / m / d') }}
                        </div>
                    </td>
                </tr>

                <tr>
                    <td>
                        <span class="cell-label">Type of amusement ride / device</span>
                        <div class="cell-val-centered" style="margin-top: 6px;">{{ $inspection->amusement_device_type }}</div>
                    </td>
                    <td>
                        <span class="cell-label">Reference standard</span>
                        <div style="text-align: center; font-weight: 800; font-size: 10.5px; margin-top: 6px;">
                            {{ $inspection->reference_standard }}
                        </div>
                    </td>
                </tr>

                <tr>
                    <td colspan="2" style="padding: 0;">
                        <table style="width: 100%; border-collapse: collapse; border: none;">
                            <tr>
                                <td style="width: 45%; border: none; border-right: 1px solid #000; padding: 4px 6px;">
                                    <span class="cell-label">Place / Park of inspection</span>
                                    <div class="cell-val-centered" style="margin-top: 6px;">
                                        {{ ($elGen['amusement_park_name'] ?? '') ?: $inspection->place_of_inspection }}
                                    </div>
                                </td>
                                <td style="width: 25%; border: none; border-right: 1px solid #000; padding: 4px 6px;">
                                    <span class="cell-label">Maximum users</span>
                                    <div class="cell-val-centered" style="margin-top: 6px; font-size: 12px;">{{ $inspection->maximum_users }}</div>
                                </td>
                                <td style="width: 30%; border: none; padding: 4px 6px;">
                                    <span class="cell-label">Year / Date of manufacture</span>
                                    <div class="cell-val-centered" style="margin-top: 6px; font-size: 12px;">{{ $inspection->date_of_manufacture }}</div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <tr>
                    <td colspan="2" style="padding: 0;">
                        <table style="width: 100%; border-collapse: collapse; border: none;">
                            <tr>
                                <td style="width: 27%; border: none; border-right: 1px solid #000; padding: 4px 6px;">
                                    <span class="cell-label">Serial number</span>
                                    <div class="cell-val-centered" style="font-size: 10.5px; margin-top: 5px;">{{ $inspection->serial_number }}</div>
                                </td>
                                <td style="width: 22%; border: none; border-right: 1px solid #000; padding: 4px 6px;">
                                    <span class="cell-label">Device category</span>
                                    <div class="cell-val-centered" style="font-size: 10.5px; margin-top: 5px;">{{ $inspection->device_category }}</div>
                                </td>
                                <td style="width: 28%; border: none; border-right: 1px solid #000; padding: 4px 6px;">
                                    <span class="cell-label">Series / type</span>
                                    <div class="cell-val-centered" style="font-size: 9px; margin-top: 5px;">{{ $inspection->series_type }}</div>
                                </td>
                                <td style="width: 23%; border: none; padding: 4px 6px;">
                                    <span class="cell-label">Test / load applied</span>
                                    <div class="cell-val-centered" style="font-size: 10.5px; margin-top: 5px;">{{ $inspection->test_load_applied }}</div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <tr>
                    <td style="width: 55%; vertical-align: top; padding: 6px;">
                        <span class="cell-label">Device / Ride specifications</span>
                        <div class="specs-text">{!! nl2br(e($inspection->device_specifications)) !!}</div>
                        @if($isElectrical && (!empty($elGen['rated_voltage']) || !empty($elGen['rated_power'])))
                            <div style="font-size: 8.5px; margin-top: 4px; border-top: 1px dashed #CBD5E1; padding-top: 3px;">
                                <strong>Electrical Rating:</strong>
                                {{ !empty($elGen['rated_voltage']) ? 'Voltage: '.$elGen['rated_voltage'] : '' }}
                                {{ !empty($elGen['rated_frequency']) ? ' | Freq: '.$elGen['rated_frequency'] : '' }}
                                {{ !empty($elGen['rated_power']) ? ' | Power: '.$elGen['rated_power'] : '' }}
                                {{ !empty($elGen['control_panel_id']) ? ' | Panel: '.$elGen['control_panel_id'] : '' }}
                            </div>
                        @endif
                    </td>
                    <td style="width: 45%; vertical-align: middle; padding: 4px;">
                        <div class="photo-box">
                            @if($inspection->device_photo && is_file(public_path($inspection->device_photo)))
                                <img src="{{ asset($inspection->device_photo) }}" alt="Device Photo">
                            @else
                                <img src="{{ asset('images/inflatable_sample.jpg') }}" alt="Device Photo">
                            @endif
                        </div>
                    </td>
                </tr>

                <tr>
                    <td colspan="2" class="defects-cell">
                        <span class="cell-label">Defects noted and alterations or repairs required before the device is put into service</span>
                        <div class="defects-center-text">{{ $inspection->defects_alterations_repairs }}</div>
                        <div class="validity-bottom-right">
                            @if($inspection->validity_date)
                                Validity: {{ $inspection->validity_date }}
                            @elseif($inspection->next_inspection_date)
                                Validity: {{ $inspection->next_inspection_date->format('d / m / Y') }}
                            @endif
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        <div>
            <div class="page-legal-disclaimer">
                This certificate is issued subject to the condition that it is understood and agreed that nothing in this report shall be deemed to relieve any designer,
                manufacturer, seller, supplier, repairer or operator of any warranty, expressed or implied, and INSPECTION SURVEILLANCE SAFETY TECHNICAL CO. FOR INSPECTION
                shall be limited to the acts or omissions of its employees, agents and subcontractors. Under no circumstances whatsoever shall INSPECTION SURVEILLANCE
                SAFETY TECHNICAL CO. FOR INSPECTION be liable for any injury or damage to any person, or occurring by reason of negligent operation or any defect in
                materials, machinery, equipment or other items other than such defects ascertainable by normally accepted testing standards and only those items inspected
                by INSPECTION SURVEILLANCE SAFETY TECHNICAL CO. FOR INSPECTION and which are covered by this certificate.
            </div>
            <div class="page-footer-bar">
                <span>INSPECTION SURVEILLANCE SAFETY TECHNICAL CO. FOR INSPECTION (CR: 7055544238)</span>
                <span>Page 1 of {{ $totalPages }}</span>
                <span>{{ $docNo }}</span>
            </div>
        </div>
    </div>

    {{-- ========================================================
         PAGE 2: CERTIFICATE SUMMARY CHECKLIST, SIGNATURES & STAMP
         ======================================================== --}}
    <div class="a4-page page-cert {{ $mode === 'checklist' ? 'is-hidden-mode' : '' }}">
        <div>
            <div class="chk-letterhead">
                <div class="chk-lh-left">
                    <img src="{{ asset('images/sts-logo.svg') }}?v=2" alt="Logo">
                    <div>
                        <div class="chk-lh-org">INSPECTION SURVEILLANCE SAFETY TECHNICAL CO. FOR INSPECTION</div>
                        <div class="chk-lh-sub">CR No: 7055544238 &bull; Wadi Laban, Makkah Road, Riyadh, KSA</div>
                    </div>
                </div>
                <div class="chk-lh-right">
                    <strong>Certificate No.:</strong> {{ $inspection->reference_no }}<br>
                    <strong>Doc No.:</strong> {{ $docNo }}
                </div>
            </div>

            @if($isElectrical)
                <div style="font-size: 9.5px; font-weight: 800; color: #1B2845; margin: 4px 0;">
                    TECHNICAL INSPECTION CHECKLIST SUMMARY (FULL A-TO-Z REPORT ATTACHED ON PAGES 3–6)
                </div>
                <table class="checklist-table">
                    <thead>
                        <tr>
                            <th style="width: 44%; text-align: left;">TECHNICAL INSPECTION SECTION</th>
                            <th style="width: 12%; text-align: center;">TOTAL</th>
                            <th style="width: 11%; text-align: center;">OK</th>
                            <th style="width: 11%; text-align: center;">NG</th>
                            <th style="width: 11%; text-align: center;">N/A</th>
                            <th style="width: 11%; text-align: center;">STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($electricalSections as $secKey => $sec)
                            @php
                                $rows = $elSectionsData[$secKey] ?? [];
                                $sOk = 0; $sNg = 0; $sNa = 0;
                                foreach ($rows as $r) {
                                    $st = strtoupper($r['status'] ?? 'OK');
                                    if ($st === 'OK') $sOk++;
                                    elseif ($st === 'NG') $sNg++;
                                    else $sNa++;
                                }
                            @endphp
                            <tr>
                                <td><strong>{{ $sec['title'] }}</strong></td>
                                <td class="col-finding">{{ count($rows) }}</td>
                                <td class="col-finding" style="color: #15803D;">{{ $sOk }}</td>
                                <td class="col-finding" style="color: {{ $sNg > 0 ? '#DC2626' : '#000' }};">{{ $sNg }}</td>
                                <td class="col-finding">{{ $sNa }}</td>
                                <td class="col-finding" style="color: {{ $sNg > 0 ? '#DC2626' : '#15803D' }};">{{ $sNg > 0 ? 'Action Req.' : 'Satisfactory' }}</td>
                            </tr>
                        @endforeach
                        <tr>
                            <td><strong>SECTION 8 – TEST EQUIPMENT &amp; MEASUREMENTS</strong></td>
                            <td class="col-finding">{{ count($elMeasurements) }}</td>
                            <td colspan="4" class="col-finding">Electrical &amp; Functional Readings Recorded (See Page 6)</td>
                        </tr>
                        <tr>
                            <td><strong>SECTION 10 – FINAL INSPECTION RESULT</strong></td>
                            <td colspan="5" class="col-finding" style="color: #1B2845;">{{ $elResult['status'] ?? 'SATISFACTORY' }}</td>
                        </tr>
                    </tbody>
                </table>
            @else
                <table class="checklist-table">
                    <thead>
                        <tr>
                            <th style="width: 28%; text-align: left;">SECTION</th>
                            <th style="width: 44%; text-align: center;">DEFICIENCIES / FINDINGS</th>
                            <th style="width: 28%; text-align: left;">CORRECTIVE ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $items = !empty($inspection->flat_checklist_items) ? $inspection->flat_checklist_items : []; @endphp
                        @forelse($items as $item)
                            <tr>
                                <td>{{ $item['section'] ?? '' }}</td>
                                <td class="col-finding">{{ $item['finding'] ?? '' }}</td>
                                <td>{{ $item['action'] ?? '' }}</td>
                            </tr>
                        @empty
                            @foreach(\App\Models\Inspection::defaultSections() as $sec)
                                <tr>
                                    <td>{{ $sec }}</td>
                                    <td class="col-finding">Satisfactory</td>
                                    <td></td>
                                </tr>
                            @endforeach
                        @endforelse
                    </tbody>
                </table>
            @endif

            <div class="cert-declaration-text">
                {!! nl2br(e($inspection->certification_text)) !!}
            </div>

            <div class="sig-block-grid">
                <div class="sig-col" style="text-align: center;">
                    <div class="sig-title-bold">Inspected by</div>
                    <div class="sig-name-bold">{{ $inspection->inspector_name }}</div>
                    <div class="sig-role">{{ $inspection->inspector_title }}</div>
                    <div class="sig-empty-space">
                        <img src="{{ asset('images/official-signature.png') }}" alt="Signature" class="sig-img">
                    </div>
                </div>

                <div class="sig-col sig-col-center">
                    <div class="sig-title-bold">Date</div>
                    <div class="sig-name-bold" style="font-style: normal;">{{ $inspection->certification_date }}</div>
                    <div class="sig-empty-space">
                        <img src="{{ asset('images/official-stamp.png') }}" alt="Official Stamp" class="stamp-img">
                    </div>
                </div>

                <div class="sig-col" style="text-align: center;">
                    <div class="sig-title-bold">Approved by</div>
                    <div class="sig-name-bold">{{ $inspection->branch_manager_name }}</div>
                    <div class="sig-role">{{ $inspection->branch_manager_title }}</div>
                    <div class="sig-empty-space">
                        <img src="{{ asset('images/official-signature.png') }}" alt="Signature" class="sig-img">
                    </div>
                </div>
            </div>

            <div class="liability-paragraph">
                <strong>LIABILITY</strong> - the Client or his assignee or supervisor in interest agrees to indemnify and hold harmless INSPECTION SURVEILLANCE SAFETY TECHNICAL CO. FOR INSPECTION from
                and against any and all claims, demands, lawsuits or actions for damages, including legal fees to persons and / or property tangible,
                intangible or otherwise which may be brought against INSPECTION SURVEILLANCE SAFETY TECHNICAL CO. FOR INSPECTION incidental to, arising out of or in connection with the
                work to be done, services to be performed or material to be furnished hereunder except for those claims caused solely and completely
                by the negligence of INSPECTION SURVEILLANCE SAFETY TECHNICAL CO. FOR INSPECTION, its directors, officers, employees or sub-contractors.<br>
                Under no circumstances whatsoever shall INSPECTION SURVEILLANCE SAFETY TECHNICAL CO. FOR INSPECTION be liable for any injury or damage to any person or property
                occurring by reason of any defect in all design, materials, machinery, equipment or other items which it is the responsibility of INSPECTION SURVEILLANCE SAFETY TECHNICAL CO. FOR INSPECTION
                to inspect under the terms specified hereunder. Nothing herein contained shall be deemed to relieve any seller, or manufacturer of its warranties, express or implied.<br>
                In the event INSPECTION SURVEILLANCE SAFETY TECHNICAL CO. FOR INSPECTION is proven negligent in any respect, the liability of INSPECTION SURVEILLANCE SAFETY TECHNICAL CO. FOR INSPECTION, its agents,
                employees and subcontractors for Proprietor's claims shall not exceed the greater of US$ 1,000 or five (5) times the total compensation
                paid to INSPECTION SURVEILLANCE SAFETY TECHNICAL CO. FOR INSPECTION for the work. Proprietor shall save, defend and hold INSPECTION SURVEILLANCE SAFETY TECHNICAL CO. FOR INSPECTION harmless against any excess thereof.
            </div>
        </div>

        <div class="page-footer-bar">
            <span>INSPECTION SURVEILLANCE SAFETY TECHNICAL CO. FOR INSPECTION (CR: 7055544238)</span>
            <span>Page 2 of {{ $totalPages }}</span>
            <span>{{ $docNo }}</span>
        </div>
    </div>

    {{-- ========================================================
         PAGES 3-6: FULL ELECTRICAL AMUSEMENT RIDE A-TO-Z CHECKLIST
         ======================================================== --}}
    @if($isElectrical)
        @php
            $renderChecklistTable = function (string $secKey) use ($electricalSections, $elSectionsData) {
                $sec = $electricalSections[$secKey];
                $rows = $elSectionsData[$secKey] ?? [];
                return ['sec' => $sec, 'rows' => $rows];
            };
        @endphp

        {{-- CHECKLIST PAGE 1 (Report Page 3): Header + Sec 1 + Sec 2 + Sec 3 --}}
        <div class="a4-page page-checklist {{ $mode === 'cert' ? 'is-hidden-mode' : '' }}">
            <div>
                <div class="chk-letterhead">
                    <div class="chk-lh-left">
                        <img src="{{ asset('images/sts-logo.svg') }}?v=2" alt="Logo">
                        <div>
                            <div class="chk-lh-org">INSPECTION SURVEILLANCE SAFETY TECHNICAL CO. FOR INSPECTION</div>
                            <div class="chk-lh-sub" style="font-weight: 700; color: #0F3A78;">ELECTRICAL AMUSEMENT RIDE – TECHNICAL INSPECTION CHECKLIST</div>
                        </div>
                    </div>
                    <div class="chk-lh-right">
                        <strong>Document No.:</strong> {{ $docNo }}<br>
                        <strong>Revision:</strong> {{ $elMeta['revision'] ?? '00' }} &bull; <strong>Type:</strong> {{ $elMeta['inspection_type'] ?? 'Periodic' }}<br>
                        <strong>Cert Ref:</strong> {{ $inspection->reference_no }}
                    </div>
                </div>

                <table class="el-meta-grid">
                    <tr>
                        <td class="lbl">Inspection Category</td>
                        <td>{{ $elMeta['inspection_category'] ?? 'Electrical Amusement Rides' }}</td>
                        <td class="lbl">Applicable Standard</td>
                        <td>{{ $elMeta['applicable_standard'] ?? \App\Support\InspectionChecklists::DEFAULT_APPLICABLE_STANDARD }}</td>
                    </tr>
                </table>

                {{-- SECTION 1: GENERAL INFORMATION --}}
                <div class="el-sec-banner">SECTION 1 – GENERAL INFORMATION</div>
                <table class="el-meta-grid">
                    <tr>
                        <td class="lbl">Client / Owner Name</td>
                        <td style="width: 28%;">{{ $inspection->applicant_name_address ?: $inspection->client_name }}</td>
                        <td class="lbl">Amusement Park Name</td>
                        <td style="width: 28%;">{{ ($elGen['amusement_park_name'] ?? '') ?: $inspection->place_of_inspection }}</td>
                    </tr>
                    <tr>
                        <td class="lbl">Inspection Location</td>
                        <td>{{ $inspection->device_location ?: $inspection->site_location }}</td>
                        <td class="lbl">Ride Name</td>
                        <td>{{ $inspection->amusement_device_type ?: $inspection->equipment_name }}</td>
                    </tr>
                    <tr>
                        <td class="lbl">Ride Type / Model</td>
                        <td>{{ $inspection->series_type }}</td>
                        <td class="lbl">Manufacturer</td>
                        <td>{{ $inspection->manufacturer_name_address }}</td>
                    </tr>
                    <tr>
                        <td class="lbl">Serial Number</td>
                        <td>{{ $inspection->serial_number ?: $inspection->equipment_id }}</td>
                        <td class="lbl">Year of Manufacture / Install</td>
                        <td>{{ $inspection->date_of_manufacture }}{{ !empty($elGen['year_of_installation']) ? ' / ' . $elGen['year_of_installation'] : '' }}</td>
                    </tr>
                    <tr>
                        <td class="lbl">Rated Capacity (Persons)</td>
                        <td>{{ $inspection->maximum_users }}</td>
                        <td class="lbl">Rated Voltage / Frequency</td>
                        <td>{{ ($elGen['rated_voltage'] ?? '') ?: '—' }} / {{ ($elGen['rated_frequency'] ?? '') ?: '—' }}</td>
                    </tr>
                    <tr>
                        <td class="lbl">Rated Power (kW)</td>
                        <td>{{ ($elGen['rated_power'] ?? '') ?: '—' }}</td>
                        <td class="lbl">Control Panel ID</td>
                        <td>{{ ($elGen['control_panel_id'] ?? '') ?: '—' }}</td>
                    </tr>
                    <tr>
                        <td class="lbl">Inspection Date</td>
                        <td>{{ optional($inspection->inspection_date)->format('d / m / Y') }}</td>
                        <td class="lbl">Inspector Name</td>
                        <td>{{ $inspection->inspector_name }}</td>
                    </tr>
                </table>

                {{-- SECTION 2 & SECTION 3 --}}
                @foreach(['documentation', 'electrical'] as $secKey)
                    @php $secData = $renderChecklistTable($secKey); @endphp
                    <div class="el-sec-banner">{{ $secData['sec']['title'] }}</div>
                    <table class="el-chk-table">
                        <thead>
                            <tr>
                                <th class="center" style="width: 28px;">No.</th>
                                <th>Inspection Item</th>
                                <th class="center" style="width: 30px;">OK</th>
                                <th class="center" style="width: 30px;">NG</th>
                                <th class="center" style="width: 30px;">N/A</th>
                                <th style="width: 145px;">Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($secData['rows'] as $idx => $row)
                                @php $st = strtoupper($row['status'] ?? 'OK'); @endphp
                                <tr>
                                    <td class="center">{{ $idx + 1 }}</td>
                                    <td>{{ $row['item'] ?? '' }}</td>
                                    <td class="center">{!! $st === 'OK' ? '<span class="el-tick el-tick-ok">&#10004;</span>' : '' !!}</td>
                                    <td class="center">{!! $st === 'NG' ? '<span class="el-tick el-tick-ng">&#10008;</span>' : '' !!}</td>
                                    <td class="center">{!! $st === 'N/A' ? '<span class="el-tick el-tick-na">&#10004;</span>' : '' !!}</td>
                                    <td>{{ $row['remark'] ?? '' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endforeach
            </div>

            <div class="page-footer-bar">
                <span>INSPECTION SURVEILLANCE SAFETY TECHNICAL CO. FOR INSPECTION</span>
                <span>Checklist Page 1 of 4 (Doc Page 3 of {{ $totalPages }})</span>
                <span>{{ $docNo }}</span>
            </div>
        </div>

        {{-- CHECKLIST PAGE 2 (Report Page 4): Sec 4 + Sec 5 (Mechanical, Frame Structure, Joints & Welding) --}}
        <div class="a4-page page-checklist {{ $mode === 'cert' ? 'is-hidden-mode' : '' }}">
            <div>
                <div class="chk-letterhead">
                    <div class="chk-lh-left">
                        <img src="{{ asset('images/sts-logo.svg') }}?v=2" alt="Logo">
                        <div>
                            <div class="chk-lh-org">INSPECTION SURVEILLANCE SAFETY TECHNICAL CO. FOR INSPECTION</div>
                            <div class="chk-lh-sub">ELECTRICAL AMUSEMENT RIDE – TECHNICAL INSPECTION CHECKLIST (CONT.)</div>
                        </div>
                    </div>
                    <div class="chk-lh-right">
                        <strong>Document No.:</strong> {{ $docNo }}<br>
                        <strong>Ride:</strong> {{ $inspection->amusement_device_type }}<br>
                        <strong>Cert Ref:</strong> {{ $inspection->reference_no }}
                    </div>
                </div>

                @foreach(['control_safety', 'mechanical_structural'] as $secKey)
                    @php $secData = $renderChecklistTable($secKey); @endphp
                    <div class="el-sec-banner">{{ $secData['sec']['title'] }}</div>
                    <table class="el-chk-table">
                        <thead>
                            <tr>
                                <th class="center" style="width: 28px;">No.</th>
                                <th>Inspection Item</th>
                                <th class="center" style="width: 30px;">OK</th>
                                <th class="center" style="width: 30px;">NG</th>
                                <th class="center" style="width: 30px;">N/A</th>
                                <th style="width: 145px;">Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($secData['rows'] as $idx => $row)
                                @php $st = strtoupper($row['status'] ?? 'OK'); @endphp
                                <tr>
                                    <td class="center">{{ $idx + 1 }}</td>
                                    <td>{{ $row['item'] ?? '' }}</td>
                                    <td class="center">{!! $st === 'OK' ? '<span class="el-tick el-tick-ok">&#10004;</span>' : '' !!}</td>
                                    <td class="center">{!! $st === 'NG' ? '<span class="el-tick el-tick-ng">&#10008;</span>' : '' !!}</td>
                                    <td class="center">{!! $st === 'N/A' ? '<span class="el-tick el-tick-na">&#10004;</span>' : '' !!}</td>
                                    <td>{{ $row['remark'] ?? '' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endforeach
            </div>

            <div class="page-footer-bar">
                <span>INSPECTION SURVEILLANCE SAFETY TECHNICAL CO. FOR INSPECTION</span>
                <span>Checklist Page 2 of 4 (Doc Page 4 of {{ $totalPages }})</span>
                <span>{{ $docNo }}</span>
            </div>
        </div>

        {{-- CHECKLIST PAGE 3 (Report Page 5): Sec 6 + Sec 7 + Sec 8 --}}
        <div class="a4-page page-checklist {{ $mode === 'cert' ? 'is-hidden-mode' : '' }}">
            <div>
                <div class="chk-letterhead">
                    <div class="chk-lh-left">
                        <img src="{{ asset('images/sts-logo.svg') }}?v=2" alt="Logo">
                        <div>
                            <div class="chk-lh-org">INSPECTION SURVEILLANCE SAFETY TECHNICAL CO. FOR INSPECTION</div>
                            <div class="chk-lh-sub">ELECTRICAL AMUSEMENT RIDE – TECHNICAL INSPECTION CHECKLIST (CONT.)</div>
                        </div>
                    </div>
                    <div class="chk-lh-right">
                        <strong>Document No.:</strong> {{ $docNo }}<br>
                        <strong>Ride:</strong> {{ $inspection->amusement_device_type }}<br>
                        <strong>Cert Ref:</strong> {{ $inspection->reference_no }}
                    </div>
                </div>

                @foreach(['operational', 'passenger_emergency'] as $secKey)
                    @php $secData = $renderChecklistTable($secKey); @endphp
                    <div class="el-sec-banner">{{ $secData['sec']['title'] }}</div>
                    <table class="el-chk-table">
                        <thead>
                            <tr>
                                <th class="center" style="width: 28px;">No.</th>
                                <th>Inspection Item</th>
                                <th class="center" style="width: 30px;">OK</th>
                                <th class="center" style="width: 30px;">NG</th>
                                <th class="center" style="width: 30px;">N/A</th>
                                <th style="width: 145px;">Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($secData['rows'] as $idx => $row)
                                @php $st = strtoupper($row['status'] ?? 'OK'); @endphp
                                <tr>
                                    <td class="center">{{ $idx + 1 }}</td>
                                    <td>{{ $row['item'] ?? '' }}</td>
                                    <td class="center">{!! $st === 'OK' ? '<span class="el-tick el-tick-ok">&#10004;</span>' : '' !!}</td>
                                    <td class="center">{!! $st === 'NG' ? '<span class="el-tick el-tick-ng">&#10008;</span>' : '' !!}</td>
                                    <td class="center">{!! $st === 'N/A' ? '<span class="el-tick el-tick-na">&#10004;</span>' : '' !!}</td>
                                    <td>{{ $row['remark'] ?? '' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endforeach

                <div class="el-sec-banner">SECTION 8 – TEST EQUIPMENT AND MEASUREMENTS</div>
                <table class="el-chk-table">
                    <thead>
                        <tr>
                            <th class="center" style="width: 28px;">No.</th>
                            <th style="width: 27%;">Test / Measurement</th>
                            <th style="width: 22%;">Measured Result</th>
                            <th style="width: 30%;">Acceptance Criteria</th>
                            <th class="center" style="width: 15%;">Result</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($elMeasurements as $mIdx => $m)
                            <tr>
                                <td class="center">{{ $mIdx + 1 }}</td>
                                <td><strong>{{ $m['test'] ?? '' }}</strong></td>
                                <td>{{ $m['measured'] ?? '' }}</td>
                                <td>{{ $m['criteria'] ?? '' }}</td>
                                <td class="center"><strong>{{ $m['result'] ?? '' }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="page-footer-bar">
                <span>INSPECTION SURVEILLANCE SAFETY TECHNICAL CO. FOR INSPECTION</span>
                <span>Checklist Page 3 of 4 (Doc Page 5 of {{ $totalPages }})</span>
                <span>{{ $docNo }}</span>
            </div>
        </div>

        {{-- CHECKLIST PAGE 4 (Report Page 6): Test Instruments + Sec 9 + Sec 10 + Sec 11 --}}
        <div class="a4-page page-checklist {{ $mode === 'cert' ? 'is-hidden-mode' : '' }}">
            <div>
                <div class="chk-letterhead">
                    <div class="chk-lh-left">
                        <img src="{{ asset('images/sts-logo.svg') }}?v=2" alt="Logo">
                        <div>
                            <div class="chk-lh-org">INSPECTION SURVEILLANCE SAFETY TECHNICAL CO. FOR INSPECTION</div>
                            <div class="chk-lh-sub">ELECTRICAL AMUSEMENT RIDE – FINAL RESULT &amp; DECLARATION</div>
                        </div>
                    </div>
                    <div class="chk-lh-right">
                        <strong>Document No.:</strong> {{ $docNo }}<br>
                        <strong>Ride:</strong> {{ $inspection->amusement_device_type }}<br>
                        <strong>Cert Ref:</strong> {{ $inspection->reference_no }}
                    </div>
                </div>

                <div class="el-sec-banner">TEST INSTRUMENTS USED (SECTION 8 CONT.)</div>
                <table class="el-chk-table">
                    <thead>
                        <tr>
                            <th style="width: 28%;">Instrument</th>
                            <th style="width: 28%;">Make / Model</th>
                            <th style="width: 22%;">Serial No.</th>
                            <th style="width: 22%;">Calibration Due Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($elInstruments as $inst)
                            <tr>
                                <td><strong>{{ $inst['instrument'] ?? '' }}</strong></td>
                                <td>{{ $inst['make_model'] ?? '' }}</td>
                                <td>{{ $inst['serial_no'] ?? '' }}</td>
                                <td>{{ $inst['calibration_due'] ?? '' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="el-sec-banner">SECTION 9 – NON-CONFORMITIES AND CORRECTIVE ACTIONS</div>
                <table class="el-chk-table">
                    <thead>
                        <tr>
                            <th class="center" style="width: 28px;">No.</th>
                            <th style="width: 34%;">Identified Defect / Non-Conformity</th>
                            <th class="center" style="width: 14%;">Risk Level</th>
                            <th style="width: 34%;">Corrective Action Required</th>
                            <th class="center" style="width: 14%;">Closure Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($elNonConfs as $ncIdx => $nc)
                            <tr>
                                <td class="center">{{ $ncIdx + 1 }}</td>
                                <td>{{ $nc['defect'] ?? '' }}</td>
                                <td class="center">{{ $nc['risk_level'] ?? '' }}</td>
                                <td>{{ $nc['action'] ?? '' }}</td>
                                <td class="center">{{ $nc['closure_status'] ?? '' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <p style="font-size: 7.5px; color: #7F1D1D; margin: 3px 0 6px;">
                    <strong>Critical Safety Defects:</strong> Any defect presenting an unacceptable risk shall result in the ride being withheld from approval for operation until the required corrective action and verification have been completed.
                </p>

                <div class="el-sec-banner">SECTION 10 – INSPECTION RESULT</div>
                @php $resStat = $elResult['status'] ?? 'SATISFACTORY'; @endphp
                <div class="result-box-row">
                    @foreach($resultOptions as $rKey => $rDesc)
                        <div class="result-opt {{ $resStat === $rKey ? 'is-checked' : '' }}">
                            <span>{!! $resStat === $rKey ? '[&#10004;]' : '[&nbsp;&nbsp;]' !!}</span>
                            <span>{{ $rDesc }}</span>
                        </div>
                    @endforeach
                </div>
                <div style="border: 1px solid #334155; padding: 6px 8px; min-height: 44px; font-size: 8.2px; margin-bottom: 6px;">
                    <strong>Inspector's Technical Remarks:</strong><br>
                    {{ !empty($elResult['technical_remarks']) ? $elResult['technical_remarks'] : '__________________________________________________________________________________' }}
                </div>

                <div class="el-sec-banner">SECTION 11 – INSPECTION DECLARATION</div>
                <div style="font-size: 8.2px; padding: 5px 7px; border: 1px solid #334155; border-top: none;">
                    I confirm that the above-mentioned amusement ride has been inspected in accordance with the applicable inspection procedure, technical requirements and relevant standards within the stated inspection scope. The findings and test results are recorded in this inspection checklist and the associated inspection report.
                </div>
                <table class="el-chk-table" style="margin-top: 4px;">
                    <thead>
                        <tr>
                            <th style="width: 33.3%;">Prepared By</th>
                            <th style="width: 33.3%;">Reviewed By</th>
                            <th style="width: 33.3%;">Approved By</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="vertical-align: top; padding: 6px;">
                                <strong>Inspector Name:</strong> {{ ($elDecl['prepared_name'] ?? '') ?: $inspection->inspector_name }}<br>
                                <div style="height: 50px; display: flex; align-items: center; justify-content: center;">
                                    <img src="{{ asset('images/official-signature.png') }}" alt="Inspector Signature" style="max-height: 46px; max-width: 115px; object-fit: contain;">
                                </div>
                                <strong>Date:</strong> {{ ($elDecl['prepared_date'] ?? '') ?: $inspection->certification_date }}
                            </td>
                            <td style="vertical-align: top; padding: 6px;">
                                <strong>Technical Manager:</strong> {{ ($elDecl['reviewed_name'] ?? '') ?: $inspection->branch_manager_name }}<br>
                                <div style="height: 50px; display: flex; align-items: center; justify-content: center;">
                                    <img src="{{ asset('images/official-stamp.png') }}" alt="Official Stamp" style="max-height: 50px; max-width: 56px; object-fit: contain;">
                                </div>
                                <strong>Date:</strong> {{ ($elDecl['reviewed_date'] ?? '') ?: $inspection->certification_date }}
                            </td>
                            <td style="vertical-align: top; padding: 6px;">
                                <strong>Authorized Signatory:</strong> {{ ($elDecl['approved_name'] ?? '') ?: $inspection->branch_manager_name }}<br>
                                <div style="height: 50px; display: flex; align-items: center; justify-content: center;">
                                    <img src="{{ asset('images/official-signature.png') }}" alt="Approver Signature" style="max-height: 46px; max-width: 115px; object-fit: contain;">
                                </div>
                                <strong>Date:</strong> {{ ($elDecl['approved_date'] ?? '') ?: $inspection->certification_date }}
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div style="font-size: 7.8px; margin-top: 5px; line-height: 1.35;">
                    <strong>Company:</strong> Inspection Surveillance Safety Technical Co. for Inspection<br>
                    <strong>Important Notice:</strong> This checklist is an inspection record, not an authorization to operate. Final acceptance and certificate issuance are subject to applicable regulatory requirements, the inspection body's approved scope and competent technical review.<br>
                    <div style="text-align: center; font-weight: 800; margin-top: 4px; color: #1B2845;">*END OF DOCUMENT*</div>
                </div>
            </div>

            <div class="page-footer-bar">
                <span>INSPECTION SURVEILLANCE SAFETY TECHNICAL CO. FOR INSPECTION (CR: 7055544238)</span>
                <span>Checklist Page 4 of 4 (Doc Page 6 of {{ $totalPages }})</span>
                <span>{{ $docNo }}</span>
            </div>
        </div>
    @endif

    <script>
        function updateLastVisiblePage() {
            const pages = Array.from(document.querySelectorAll('.a4-page')).filter(function (el) {
                return !el.classList.contains('is-hidden-mode');
            });
            document.querySelectorAll('.a4-page').forEach(function (el) {
                el.classList.remove('is-last-visible');
            });
            if (pages.length > 0) {
                pages[pages.length - 1].classList.add('is-last-visible');
            }
        }

        function setPrintMode(mode) {
            document.querySelectorAll('.page-cert').forEach(function (el) {
                el.classList.toggle('is-hidden-mode', mode === 'checklist');
            });
            document.querySelectorAll('.page-checklist').forEach(function (el) {
                el.classList.toggle('is-hidden-mode', mode === 'cert');
            });
            document.querySelectorAll('.toolbar .btn-mode').forEach(function (btn) {
                btn.classList.remove('is-active');
                if ((mode === 'all' && btn.textContent.includes('Full')) ||
                    (mode === 'cert' && btn.textContent.includes('Certificate')) ||
                    (mode === 'checklist' && btn.textContent.includes('Checklist'))) {
                    btn.classList.add('is-active');
                }
            });
            updateLastVisiblePage();
        }

        document.addEventListener('DOMContentLoaded', updateLastVisiblePage);
    </script>

    @if(request()->has('print') || request()->has('download'))
    <script>
        window.addEventListener('load', function() {
            setTimeout(function() { window.print(); }, 500);
        });
    </script>
    @endif
</body>
</html>
