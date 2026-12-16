@extends('layouts.app')

@section('title', 'Certificate ' . $inspection->reference_no)
@section('page-title', 'Certificate: ' . $inspection->reference_no)

@section('content')
@php
    $isElectrical = $inspection->isElectricalRide();
    $elMeta = $electricalData['meta'] ?? [];
    $elGen = $electricalData['general'] ?? [];
    $elSectionsData = $electricalData['sections'] ?? [];
    $elMeasurements = $electricalData['measurements'] ?? [];
    $elInstruments = $electricalData['instruments'] ?? [];
    $elNonConfs = $electricalData['non_conformities'] ?? [];
    $elResult = $electricalData['result'] ?? [];
    $elDecl = $electricalData['declaration'] ?? [];
@endphp

<div class="card">
    <div class="card-header">
        <div>
            <span class="card-title">{{ $inspection->certificate_title ?? 'Certificate of Thorough Examination' }}</span>
            <span class="badge badge-{{ strtolower($inspection->overall_status ?? 'passed') }}" style="margin-left: 10px;">
                {{ $inspection->overall_status ?? 'Passed' }}
            </span>
        </div>
        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
            <a href="{{ route('inspections.verify', $inspection->id) }}" target="_blank" class="btn btn-outline" style="border-color: #2563EB; color: #2563EB; font-weight: 700;">
                &#128241; View QR Verification (تفاصيل لعبة)
            </a>
            <a href="{{ route('inspections.print', $inspection) }}" target="_blank" class="btn btn-gold" style="font-weight: 700;">
                &#128438; Print Certificate &amp; Checklist
            </a>
            @if($isElectrical)
                <a href="{{ route('inspections.print', $inspection) }}?mode=checklist" target="_blank" class="btn btn-primary" style="font-weight: 700;">
                    &#128203; Print Checklist Only
                </a>
            @endif
            <a href="{{ route('inspections.edit', $inspection) }}" class="btn btn-outline">Edit</a>
            <a href="{{ route('inspections.index') }}" class="btn btn-outline">All Certificates</a>
        </div>
    </div>

    {{-- HIGHLIGHT SUMMARY --}}
    <div style="background: #F8FAFC; border: 1px solid var(--sts-border); border-radius: 8px; padding: 18px; margin-bottom: 20px;">
        <div style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 15px;">
            <div>
                <span style="font-size: 11px; text-transform: uppercase; color: var(--sts-muted); font-weight: 700; letter-spacing: 0.5px;">Certificate No.</span>
                <div style="font-size: 18px; font-weight: 800; color: #C00000;">{{ $inspection->reference_no }}</div>
            </div>
            <div>
                <span style="font-size: 11px; text-transform: uppercase; color: var(--sts-muted); font-weight: 700; letter-spacing: 0.5px;">Document No.</span>
                <div style="font-size: 14px; font-weight: 700; color: var(--sts-navy);">{{ $inspection->document_no ?: ($elMeta['document_no'] ?? 'ISST-CHK-EL-001') }}</div>
            </div>
            <div>
                <span style="font-size: 11px; text-transform: uppercase; color: var(--sts-muted); font-weight: 700; letter-spacing: 0.5px;">Date Inspected</span>
                <div style="font-size: 15px; font-weight: 700; color: #1D4ED8;">
                    {{ optional($inspection->inspection_date)->format('d / m / Y') ?? '—' }}
                </div>
            </div>
            <div>
                <span style="font-size: 11px; text-transform: uppercase; color: var(--sts-muted); font-weight: 700; letter-spacing: 0.5px;">Inspection Expiry Date</span>
                <div style="font-size: 15px; font-weight: 700; color: #DC2626;">
                    {{ optional($inspection->next_inspection_date)->format('d / m / Y') ?? ($inspection->validity_date ?? '—') }}
                </div>
            </div>
            <div>
                <span style="font-size: 11px; text-transform: uppercase; color: var(--sts-muted); font-weight: 700; letter-spacing: 0.5px;">Permit Number</span>
                <div style="font-size: 15px; font-weight: 700; color: var(--sts-navy);">{{ $inspection->permit_number ?: 'N/A' }}</div>
            </div>
        </div>
    </div>

    {{-- KEY DETAILS GRID --}}
    <div class="form-grid" style="margin-bottom: 24px;">
        <div><strong>Client / Owner Name:</strong><br>{{ $inspection->applicant_name_address ?: $inspection->client_name }}</div>
        <div><strong>Inspection Location:</strong><br>{{ $inspection->device_location ?: $inspection->site_location }}</div>
        @if($isElectrical)
            <div><strong>Amusement Park Name:</strong><br>{{ ($elGen['amusement_park_name'] ?? '') ?: ($inspection->place_of_inspection ?: 'N/A') }}</div>
            <div><strong>Inspection Type:</strong><br>{{ $elMeta['inspection_type'] ?? 'Periodic' }} (Rev. {{ $elMeta['revision'] ?? '00' }})</div>
        @endif
        <div><strong>Ride Name / Device Type:</strong><br>{{ $inspection->amusement_device_type ?: $inspection->equipment_name }}</div>
        <div><strong>Ride Type / Model:</strong><br>{{ $inspection->series_type ?: 'N/A' }}</div>
        <div><strong>Manufacturer:</strong><br>{{ $inspection->manufacturer_name_address ?: 'N/A' }}</div>
        <div><strong>Serial Number:</strong><br>{{ $inspection->serial_number ?: $inspection->equipment_id ?: 'N/A' }}</div>
        <div><strong>Year of Manufacture / Installation:</strong><br>{{ $inspection->date_of_manufacture ?: 'N/A' }}{{ !empty($elGen['year_of_installation']) ? ' / Installed: ' . $elGen['year_of_installation'] : '' }}</div>
        <div><strong>Rated Capacity (Persons):</strong><br>{{ $inspection->maximum_users ? $inspection->maximum_users . ' persons' : 'N/A' }}</div>
        @if($isElectrical)
            <div><strong>Electrical Rating (V / Hz / kW):</strong><br>{{ ($elGen['rated_voltage'] ?? '') ?: '—' }} | {{ ($elGen['rated_frequency'] ?? '') ?: '—' }} | {{ ($elGen['rated_power'] ?? '') ?: '—' }}</div>
            <div><strong>Control Panel ID:</strong><br>{{ ($elGen['control_panel_id'] ?? '') ?: 'N/A' }}</div>
        @endif
        <div><strong>Reference Standard:</strong><br>{{ $inspection->reference_standard ?: ($elMeta['applicable_standard'] ?? 'N/A') }}</div>
    </div>

    @if($inspection->device_photo && is_file(public_path($inspection->device_photo)))
        <div style="margin-bottom: 24px;">
            <strong>Equipment Photo:</strong>
            <div style="margin-top: 8px;">
                <img src="{{ asset($inspection->device_photo) }}" alt="Device Photo" style="max-height: 220px; border-radius: 6px; border: 1px solid var(--sts-border); box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            </div>
        </div>
    @endif

    @if($isElectrical)
        {{-- FULL A-TO-Z ELECTRICAL AMUSEMENT RIDE CHECKLIST SUMMARY --}}
        @php
            $okCnt = 0; $ngCnt = 0; $naCnt = 0;
            foreach ($elSectionsData as $rows) {
                foreach ($rows as $r) {
                    $st = strtoupper($r['status'] ?? 'OK');
                    if ($st === 'OK') $okCnt++;
                    elseif ($st === 'NG') $ngCnt++;
                    else $naCnt++;
                }
            }
        @endphp

        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 2px solid var(--sts-gold);">
            <h3 class="card-title" style="margin: 0;">ELECTRICAL AMUSEMENT RIDE – TECHNICAL INSPECTION CHECKLIST ({{ $elMeta['document_no'] ?? 'ISST-CHK-EL-001' }})</h3>
            <div class="chk-counters">
                <span class="chk-pill-stat is-ok">OK: {{ $okCnt }}</span>
                <span class="chk-pill-stat is-ng">NG: {{ $ngCnt }}</span>
                <span class="chk-pill-stat is-na">N/A: {{ $naCnt }}</span>
            </div>
        </div>

        @foreach($electricalSections as $secKey => $sec)
            @php $rows = $elSectionsData[$secKey] ?? []; @endphp
            <div class="chk-section-card">
                <div class="chk-section-head">
                    <div class="chk-section-title-wrap">
                        <span class="chk-section-title">{{ $sec['title'] }}</span>
                        <span class="chk-section-badge">{{ count($rows) }} items</span>
                    </div>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 48px;">No.</th>
                                <th>Inspection Item</th>
                                <th style="width: 110px; text-align: center;">Result</th>
                                <th style="width: 260px;">Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rows as $idx => $row)
                                @php $st = strtoupper($row['status'] ?? 'OK'); @endphp
                                <tr class="{{ $st === 'NG' ? 'row-ng' : '' }}">
                                    <td>{{ $idx + 1 }}</td>
                                    <td>{{ $row['item'] ?? '' }}</td>
                                    <td style="text-align: center;">
                                        <span class="badge {{ $st === 'OK' ? 'badge-passed' : ($st === 'NG' ? 'badge-failed' : '') }}" style="{{ $st === 'N/A' ? 'background:#E2E8F0; color:#475569;' : '' }}">
                                            {{ $st }}
                                        </span>
                                    </td>
                                    <td style="color: var(--sts-muted);">{{ !empty($row['remark']) ? $row['remark'] : '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach

        {{-- SECTION 8 --}}
        <div class="chk-section-card">
            <div class="chk-section-head"><span class="chk-section-title">SECTION 8 – TEST EQUIPMENT AND MEASUREMENTS</span></div>
            <div style="padding: 16px;">
                <div class="table-wrap" style="margin-bottom: 16px;">
                    <table>
                        <thead><tr><th>#</th><th>Test / Measurement</th><th>Measured Result</th><th>Acceptance Criteria</th><th>Result</th></tr></thead>
                        <tbody>
                            @foreach($elMeasurements as $mIdx => $m)
                                <tr>
                                    <td>{{ $mIdx + 1 }}</td>
                                    <td><strong>{{ $m['test'] ?? '' }}</strong></td>
                                    <td>{{ !empty($m['measured']) ? $m['measured'] : '—' }}</td>
                                    <td>{{ $m['criteria'] ?? '' }}</td>
                                    <td><strong>{{ !empty($m['result']) ? $m['result'] : '—' }}</strong></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <h4 style="font-size: 13px; color: var(--sts-navy); margin-bottom: 8px;">Test Instruments Used</h4>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Instrument</th><th>Make / Model</th><th>Serial No.</th><th>Calibration Due Date</th></tr></thead>
                        <tbody>
                            @foreach($elInstruments as $inst)
                                <tr>
                                    <td><strong>{{ $inst['instrument'] ?? '' }}</strong></td>
                                    <td>{{ !empty($inst['make_model']) ? $inst['make_model'] : '—' }}</td>
                                    <td>{{ !empty($inst['serial_no']) ? $inst['serial_no'] : '—' }}</td>
                                    <td>{{ !empty($inst['calibration_due']) ? $inst['calibration_due'] : '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- SECTION 9 --}}
        <div class="chk-section-card">
            <div class="chk-section-head"><span class="chk-section-title">SECTION 9 – NON-CONFORMITIES AND CORRECTIVE ACTIONS</span></div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>#</th><th>Identified Defect / Non-Conformity</th><th>Risk Level</th><th>Corrective Action Required</th><th>Closure Status</th></tr></thead>
                    <tbody>
                        @foreach($elNonConfs as $ncIdx => $nc)
                            <tr>
                                <td>{{ $ncIdx + 1 }}</td>
                                <td>{{ !empty($nc['defect']) ? $nc['defect'] : '—' }}</td>
                                <td>{{ !empty($nc['risk_level']) ? $nc['risk_level'] : '—' }}</td>
                                <td>{{ !empty($nc['action']) ? $nc['action'] : '—' }}</td>
                                <td>{{ !empty($nc['closure_status']) ? $nc['closure_status'] : '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- SECTION 10 --}}
        <div class="chk-section-card">
            <div class="chk-section-head"><span class="chk-section-title">SECTION 10 – INSPECTION RESULT</span></div>
            <div style="padding: 16px;">
                <p><strong>Selected Result:</strong> <span class="badge badge-{{ strtolower($inspection->overall_status ?? 'passed') }}">{{ $elResult['status'] ?? 'SATISFACTORY' }}</span></p>
                @if(!empty($elResult['technical_remarks']))
                    <p style="margin-top: 8px;"><strong>Inspector's Technical Remarks:</strong><br>{{ $elResult['technical_remarks'] }}</p>
                @endif
            </div>
        </div>
    @else
        {{-- LEGACY 18-POINT CHECKLIST PREVIEW --}}
        <h3 class="card-title" style="margin-bottom: 12px;">18-Point Technical &amp; Safety Examination Checklist</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th style="width: 40px;">#</th>
                        <th>Examination Section</th>
                        <th>Deficiencies / Findings</th>
                        <th>Corrective Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $items = !empty($inspection->flat_checklist_items) ? $inspection->flat_checklist_items : \App\Models\Inspection::defaultChecklist();
                    @endphp
                    @foreach($items as $i => $item)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td><strong>{{ $item['section'] ?? '' }}</strong></td>
                            <td>
                                @php $finding = $item['finding'] ?? 'Satisfactory'; @endphp
                                <span style="font-weight: 700; color: {{ in_array($finding, ['Satisfactory', 'Pass']) ? '#16A34A' : '#DC2626' }};">
                                    {{ $finding }}
                                </span>
                            </td>
                            <td style="color: var(--sts-muted);">{{ !empty($item['action']) ? $item['action'] : '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    {{-- SIGNATURES & DECLARATION --}}
    <div style="margin-top: 24px; padding-top: 18px; border-top: 1px solid var(--sts-border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
        <div>
            <span style="font-size: 12px; color: var(--sts-muted); display: block;">Prepared / Inspected By:</span>
            <strong>{{ ($elDecl['prepared_name'] ?? '') ?: $inspection->inspector_name }}</strong><br>
            <small style="color: var(--sts-muted);">{{ $inspection->inspector_title ?? 'Inspection Engineer' }}</small>
            <div style="margin-top: 6px;">
                <img src="{{ asset('images/official-signature.png') }}" alt="Inspector Signature" style="height: 48px; width: auto; object-fit: contain;">
            </div>
        </div>
        @if($isElectrical && !empty($elDecl['reviewed_name']))
            <div>
                <span style="font-size: 12px; color: var(--sts-muted); display: block;">Reviewed By (Technical Manager):</span>
                <strong>{{ $elDecl['reviewed_name'] }}</strong><br>
                <small style="color: var(--sts-muted);">{{ ($elDecl['reviewed_date'] ?? '') ?: $inspection->certification_date }}</small>
            </div>
        @endif
        <div style="text-align: center;">
            <span style="font-size: 12px; color: var(--sts-muted); display: block;">Certification Date &amp; Official Stamp:</span>
            <strong>{{ $inspection->certification_date ?? optional($inspection->inspection_date)->format('M j, Y') }}</strong>
            <div style="margin-top: 6px;">
                <img src="{{ asset('images/official-stamp.png') }}" alt="Official Stamp" style="height: 72px; width: auto; object-fit: contain;">
            </div>
        </div>
        <div>
            <span style="font-size: 12px; color: var(--sts-muted); display: block;">Approved By:</span>
            <strong>{{ ($elDecl['approved_name'] ?? '') ?: ($inspection->branch_manager_name ?? 'Engineer Adnan Bajwa') }}</strong><br>
            <small style="color: var(--sts-muted);">{{ $inspection->branch_manager_title ?? 'Technical Manager' }}</small>
            <div style="margin-top: 6px;">
                <img src="{{ asset('images/official-signature.png') }}" alt="Authorized Signature" style="height: 48px; width: auto; object-fit: contain;">
            </div>
        </div>
    </div>
</div>
@endsection
