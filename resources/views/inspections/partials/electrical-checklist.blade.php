@php
    $elSectionsData = old('el_sections', $electricalData['sections'] ?? []);
    $elMeasurements = old('el_measurements', $electricalData['measurements'] ?? []);
    $elInstruments  = old('el_instruments', $electricalData['instruments'] ?? []);
    $elNonConfs     = old('el_non_conformities', $electricalData['non_conformities'] ?? []);
    $elResultStatus = old('el_result_status', $electricalData['result']['status'] ?? 'SATISFACTORY');
    $elTechRemarks  = old('el_technical_remarks', $electricalData['result']['technical_remarks'] ?? ($inspection?->findings ?? ''));
    $elDecl         = $electricalData['declaration'] ?? [];
@endphp

<div id="electrical-checklist-wrapper">
    {{-- STICKY SUMMARY & NAVIGATION BAR --}}
    <div class="chk-sticky-bar">
        <div class="chk-bar-top">
            <div>
                <strong style="color: var(--sts-navy); font-size: 14.5px;">
                    INSPECTION SURVEILLANCE SAFETY TECHNICAL — ELECTRICAL AMUSEMENT RIDE A-TO-Z CHECKLIST
                </strong>
                <div style="font-size: 11.5px; color: var(--sts-muted);">
                    Covers Documentation, Electrical, Control &amp; Interlocks, Mechanical, Frame Structure, Joints, Welding, Operational &amp; Emergency Safety
                </div>
            </div>
            <div class="chk-counters">
                <span class="chk-pill-stat">Total: <span id="chk-total-count">0</span></span>
                <span class="chk-pill-stat is-ok">OK: <span id="chk-ok-count">0</span></span>
                <span class="chk-pill-stat is-ng">NG: <span id="chk-ng-count">0</span></span>
                <span class="chk-pill-stat is-na">N/A: <span id="chk-na-count">0</span></span>
            </div>
        </div>

        <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-top: 10px;">
            <button type="button" class="btn btn-primary btn-sm" onclick="setGlobalChecklistStatus('OK')">
                &#10004; Set All Checklist Items OK
            </button>
            <button type="button" class="btn btn-outline btn-sm" onclick="toggleAllChecklistSections(false)">
                Expand All Sections
            </button>
            <button type="button" class="btn btn-outline btn-sm" onclick="toggleAllChecklistSections(true)">
                Collapse All Sections
            </button>
            <button type="button" class="btn btn-gold btn-sm" onclick="importNgToNonConformities()">
                &#9888; Copy NG Items to Section 9 Non-Conformities
            </button>
        </div>

        <div class="chk-jump-pills">
            @foreach($electricalSections as $secKey => $sec)
                <a href="#sec-{{ $secKey }}" class="chk-jump-pill">Sec {{ $sec['number'] }}: {{ $sec['short'] }}</a>
            @endforeach
            <a href="#sec-measurements" class="chk-jump-pill">Sec 8: Test &amp; Instruments</a>
            <a href="#sec-nonconformities" class="chk-jump-pill">Sec 9: Non-Conformities</a>
            <a href="#sec-result" class="chk-jump-pill">Sec 10: Result</a>
            <a href="#sec-declaration" class="chk-jump-pill">Sec 11: Declaration</a>
        </div>
    </div>

    {{-- SECTIONS 2 TO 7 --}}
    @foreach($electricalSections as $secKey => $sec)
        @php
            $rows = $elSectionsData[$secKey] ?? [];
        @endphp
        <div class="chk-section-card" id="sec-{{ $secKey }}" data-section-key="{{ $secKey }}">
            <div class="chk-section-head" onclick="toggleChecklistSection('{{ $secKey }}', event)">
                <div class="chk-section-title-wrap">
                    <span class="chk-section-title">{{ $sec['title'] }}</span>
                    <span class="chk-section-badge">{{ $sec['badge'] }} ({{ count($sec['items']) }} items)</span>
                    <span class="chk-pill-stat" id="sec-stat-{{ $secKey }}">OK: {{ count($sec['items']) }}</span>
                </div>
                <div class="chk-section-actions" onclick="event.stopPropagation()">
                    <button type="button" class="btn btn-outline btn-sm" onclick="setSectionChecklistStatus('{{ $secKey }}', 'OK')">All OK</button>
                    <button type="button" class="btn btn-outline btn-sm" onclick="setSectionChecklistStatus('{{ $secKey }}', 'N/A')">All N/A</button>
                    <button type="button" class="btn btn-outline btn-sm" id="btn-collapse-{{ $secKey }}" onclick="toggleChecklistSection('{{ $secKey }}')">Collapse</button>
                </div>
            </div>

            <div class="chk-section-body" id="body-{{ $secKey }}">
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 48px;">No.</th>
                                <th>Inspection Item</th>
                                <th style="width: 170px; text-align: center;">Status (OK / NG / N/A)</th>
                                <th style="width: 260px;">Remarks / Observations</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sec['items'] as $idx => $itemLabel)
                                @php
                                    $row = $rows[$idx] ?? [];
                                    $status = strtoupper($row['status'] ?? 'OK');
                                    if (!in_array($status, ['OK', 'NG', 'N/A'], true)) {
                                        $status = 'OK';
                                    }
                                    $remark = $row['remark'] ?? '';
                                    $rowClass = $status === 'NG' ? 'row-ng' : ($status === 'N/A' ? 'row-na' : '');

                                    $tagPrefix = null;
                                    $displayText = $itemLabel;
                                    foreach (['Frame Structure:', 'Joints:', 'Welding:', 'Mechanical:', 'Access & Guarding:', 'Emergency:'] as $prefix) {
                                        if (str_starts_with($itemLabel, $prefix)) {
                                            $tagPrefix = rtrim($prefix, ':');
                                            $displayText = trim(substr($itemLabel, strlen($prefix)));
                                            break;
                                        }
                                    }
                                @endphp
                                <tr class="chk-item-row {{ $rowClass }}" data-sec="{{ $secKey }}" data-idx="{{ $idx }}" data-item-text="{{ $itemLabel }}">
                                    <td><strong>{{ $idx + 1 }}</strong></td>
                                    <td>
                                        <input type="hidden" name="el_sections[{{ $secKey }}][{{ $idx }}][item]" value="{{ $itemLabel }}">
                                        @if($tagPrefix)
                                            <span class="chk-tag-prefix">{{ $tagPrefix }}</span>
                                        @endif
                                        <span>{{ $displayText }}</span>
                                    </td>
                                    <td style="text-align: center;">
                                        <div class="chk-toggle-group">
                                            @foreach(['OK', 'NG', 'N/A'] as $opt)
                                                <label class="chk-toggle-label">
                                                    <input type="radio"
                                                           class="chk-status-radio"
                                                           name="el_sections[{{ $secKey }}][{{ $idx }}][status]"
                                                           value="{{ $opt }}"
                                                           {{ $status === $opt ? 'checked' : '' }}
                                                           onchange="onChecklistStatusChange(this)">
                                                    <span class="chk-toggle-btn">{{ $opt }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td>
                                        <input type="text"
                                               class="chk-remark-input"
                                               name="el_sections[{{ $secKey }}][{{ $idx }}][remark]"
                                               value="{{ $remark }}"
                                               placeholder="{{ $status === 'NG' ? 'Describe defect / observation...' : 'Optional note' }}"
                                               style="padding: 6px 10px; font-size: 13px;">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endforeach

    {{-- SECTION 8 – TEST EQUIPMENT AND MEASUREMENTS --}}
    <div class="chk-section-card" id="sec-measurements">
        <div class="chk-section-head">
            <div class="chk-section-title-wrap">
                <span class="chk-section-title">SECTION 8 – TEST EQUIPMENT AND MEASUREMENTS</span>
                <span class="chk-section-badge">Electrical &amp; Functional Readings + Instruments</span>
            </div>
        </div>
        <div style="padding: 16px;">
            <div class="table-wrap" style="margin-bottom: 18px;">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 48px;">No.</th>
                            <th style="width: 24%;">Test / Measurement</th>
                            <th style="width: 24%;">Measured Result</th>
                            <th style="width: 30%;">Acceptance Criteria</th>
                            <th style="width: 16%;">Result</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($elMeasurements as $mIdx => $meas)
                            <tr>
                                <td><strong>{{ $mIdx + 1 }}</strong></td>
                                <td>
                                    <strong>{{ $meas['test'] ?? '' }}</strong>
                                    <input type="hidden" name="el_measurements[{{ $mIdx }}][test]" value="{{ $meas['test'] ?? '' }}">
                                </td>
                                <td>
                                    <input type="text" name="el_measurements[{{ $mIdx }}][measured]" value="{{ $meas['measured'] ?? '' }}" placeholder="e.g. 380V / 0.15 Ω / 28 ms" style="padding: 6px 10px; font-size: 13px;">
                                </td>
                                <td>
                                    <input type="text" name="el_measurements[{{ $mIdx }}][criteria]" value="{{ $meas['criteria'] ?? '' }}" style="padding: 6px 10px; font-size: 13px;">
                                </td>
                                <td>
                                    <select name="el_measurements[{{ $mIdx }}][result]" style="padding: 6px 8px; font-size: 13px;">
                                        @php $mRes = $meas['result'] ?? ''; @endphp
                                        <option value="" {{ $mRes === '' ? 'selected' : '' }}>— Select —</option>
                                        <option value="OK / Pass" {{ $mRes === 'OK / Pass' ? 'selected' : '' }}>OK / Pass</option>
                                        <option value="NG / Fail" {{ $mRes === 'NG / Fail' ? 'selected' : '' }}>NG / Fail</option>
                                        <option value="N/A" {{ $mRes === 'N/A' ? 'selected' : '' }}>N/A</option>
                                    </select>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <h4 style="font-size: 13.5px; color: var(--sts-navy); margin-bottom: 10px;">Test Instruments Used</h4>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 26%;">Instrument</th>
                            <th style="width: 26%;">Make / Model</th>
                            <th style="width: 24%;">Serial No.</th>
                            <th style="width: 24%;">Calibration Due Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($elInstruments as $iIdx => $inst)
                            <tr>
                                <td>
                                    <strong>{{ $inst['instrument'] ?? '' }}</strong>
                                    <input type="hidden" name="el_instruments[{{ $iIdx }}][instrument]" value="{{ $inst['instrument'] ?? '' }}">
                                </td>
                                <td>
                                    <input type="text" name="el_instruments[{{ $iIdx }}][make_model]" value="{{ $inst['make_model'] ?? '' }}" placeholder="e.g. Fluke 1664FC" style="padding: 6px 10px; font-size: 13px;">
                                </td>
                                <td>
                                    <input type="text" name="el_instruments[{{ $iIdx }}][serial_no]" value="{{ $inst['serial_no'] ?? '' }}" placeholder="Instrument Serial No." style="padding: 6px 10px; font-size: 13px;">
                                </td>
                                <td>
                                    <input type="text" name="el_instruments[{{ $iIdx }}][calibration_due]" value="{{ $inst['calibration_due'] ?? '' }}" placeholder="DD/MM/YYYY" style="padding: 6px 10px; font-size: 13px;">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- SECTION 9 – NON-CONFORMITIES AND CORRECTIVE ACTIONS --}}
    <div class="chk-section-card" id="sec-nonconformities">
        <div class="chk-section-head">
            <div class="chk-section-title-wrap">
                <span class="chk-section-title">SECTION 9 – NON-CONFORMITIES AND CORRECTIVE ACTIONS</span>
            </div>
            <div class="chk-section-actions">
                <button type="button" class="btn btn-gold btn-sm" onclick="importNgToNonConformities()">Auto-Import NG Items</button>
                <button type="button" class="btn btn-outline btn-sm" onclick="addNonConformityRow()">+ Add Row</button>
            </div>
        </div>
        <div style="padding: 16px;">
            <div class="table-wrap">
                <table id="nc-table">
                    <thead>
                        <tr>
                            <th style="width: 44px;">No.</th>
                            <th>Identified Defect / Non-Conformity</th>
                            <th style="width: 140px;">Risk Level</th>
                            <th>Corrective Action Required</th>
                            <th style="width: 145px;">Closure Status</th>
                            <th style="width: 46px;"></th>
                        </tr>
                    </thead>
                    <tbody id="nc-tbody">
                        @foreach($elNonConfs as $ncIdx => $nc)
                            <tr>
                                <td class="nc-row-num"><strong>{{ $ncIdx + 1 }}</strong></td>
                                <td><input type="text" name="el_non_conformities[{{ $ncIdx }}][defect]" value="{{ $nc['defect'] ?? '' }}" placeholder="Describe defect or non-conformity" style="padding: 6px 10px; font-size: 13px;"></td>
                                <td>
                                    @php $rl = $nc['risk_level'] ?? ''; @endphp
                                    <select name="el_non_conformities[{{ $ncIdx }}][risk_level]" style="padding: 6px 8px; font-size: 13px;">
                                        <option value="" {{ $rl === '' ? 'selected' : '' }}>—</option>
                                        <option value="Low" {{ $rl === 'Low' ? 'selected' : '' }}>Low</option>
                                        <option value="Medium" {{ $rl === 'Medium' ? 'selected' : '' }}>Medium</option>
                                        <option value="High" {{ $rl === 'High' ? 'selected' : '' }}>High</option>
                                        <option value="Critical" {{ $rl === 'Critical' ? 'selected' : '' }}>Critical</option>
                                    </select>
                                </td>
                                <td><input type="text" name="el_non_conformities[{{ $ncIdx }}][action]" value="{{ $nc['action'] ?? '' }}" placeholder="Corrective action required" style="padding: 6px 10px; font-size: 13px;"></td>
                                <td>
                                    @php $cs = $nc['closure_status'] ?? ''; @endphp
                                    <select name="el_non_conformities[{{ $ncIdx }}][closure_status]" style="padding: 6px 8px; font-size: 13px;">
                                        <option value="" {{ $cs === '' ? 'selected' : '' }}>—</option>
                                        <option value="Open" {{ $cs === 'Open' ? 'selected' : '' }}>Open</option>
                                        <option value="In Progress" {{ $cs === 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                        <option value="Closed" {{ $cs === 'Closed' ? 'selected' : '' }}>Closed</option>
                                        <option value="Verified" {{ $cs === 'Verified' ? 'selected' : '' }}>Verified</option>
                                    </select>
                                </td>
                                <td style="text-align: center;">
                                    <button type="button" class="btn btn-outline btn-sm" onclick="removeNonConformityRow(this)" title="Remove row">&times;</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="margin-top: 12px; padding: 10px 14px; background: #FEF2F2; border: 1px solid #FECACA; border-radius: 6px; font-size: 12.5px; color: #991B1B;">
                <strong>Critical Safety Defects:</strong> Any defect presenting an unacceptable risk shall result in the ride being withheld from approval for operation until the required corrective action and verification have been completed.
            </div>
        </div>
    </div>

    {{-- SECTION 10 – INSPECTION RESULT & TECHNICAL REMARKS --}}
    <div class="chk-section-card" id="sec-result">
        <div class="chk-section-head">
            <div class="chk-section-title-wrap">
                <span class="chk-section-title">SECTION 10 – INSPECTION RESULT</span>
            </div>
        </div>
        <div style="padding: 16px;">
            <div class="chk-result-grid" style="margin-bottom: 16px;">
                @foreach($resultOptions as $resKey => $resDesc)
                    <label class="chk-result-card {{ $elResultStatus === $resKey ? 'is-selected' : '' }}">
                        <input type="radio"
                               name="el_result_status"
                               value="{{ $resKey }}"
                               {{ $elResultStatus === $resKey ? 'checked' : '' }}
                               onchange="onResultOptionChange(this)">
                        <div>
                            <strong style="display: block; color: var(--sts-navy); font-size: 13.5px;">{{ $resKey }}</strong>
                            <span style="font-size: 12px; color: var(--sts-muted);">{{ $resDesc }}</span>
                        </div>
                    </label>
                @endforeach
            </div>

            <div class="form-group">
                <label for="el_technical_remarks">Inspector's Technical Remarks</label>
                <textarea id="el_technical_remarks" name="el_technical_remarks" rows="3" placeholder="Enter detailed technical findings, observations, or operating conditions...">{{ $elTechRemarks }}</textarea>
            </div>
        </div>
    </div>

    {{-- SECTION 11 – INSPECTION DECLARATION --}}
    <div class="chk-section-card" id="sec-declaration">
        <div class="chk-section-head">
            <div class="chk-section-title-wrap">
                <span class="chk-section-title">SECTION 11 – INSPECTION DECLARATION</span>
            </div>
        </div>
        <div style="padding: 16px;">
            <div style="background: #F8FAFC; border: 1px solid var(--sts-border); border-radius: 8px; padding: 12px 14px; font-size: 13px; margin-bottom: 16px; color: var(--sts-text);">
                I confirm that the above-mentioned amusement ride has been inspected in accordance with the applicable inspection procedure, technical requirements and relevant standards within the stated inspection scope. The findings and test results are recorded in this inspection checklist and the associated inspection report.
            </div>

            <div class="form-grid" style="grid-template-columns: repeat(3, minmax(0, 1fr));">
                <div class="form-group">
                    <label for="decl_prepared_name">Prepared By (Inspector Name)</label>
                    <input type="text" id="decl_prepared_name" name="decl_prepared_name" value="{{ old('decl_prepared_name', $elDecl['prepared_name'] ?? '') }}" placeholder="Auto-uses Inspector Name if blank">
                    <label for="decl_prepared_date" style="margin-top: 4px;">Prepared Date</label>
                    <input type="text" id="decl_prepared_date" name="decl_prepared_date" value="{{ old('decl_prepared_date', $elDecl['prepared_date'] ?? '') }}" placeholder="e.g. 14/12/2026">
                </div>

                <div class="form-group">
                    <label for="decl_reviewed_name">Reviewed By (Technical Manager)</label>
                    <input type="text" id="decl_reviewed_name" name="decl_reviewed_name" value="{{ old('decl_reviewed_name', $elDecl['reviewed_name'] ?? '') }}" placeholder="e.g. Engineer Adnan Bajwa">
                    <label for="decl_reviewed_date" style="margin-top: 4px;">Reviewed Date</label>
                    <input type="text" id="decl_reviewed_date" name="decl_reviewed_date" value="{{ old('decl_reviewed_date', $elDecl['reviewed_date'] ?? '') }}" placeholder="e.g. 14/12/2026">
                </div>

                <div class="form-group">
                    <label for="decl_approved_name">Approved By (Authorized Signatory)</label>
                    <input type="text" id="decl_approved_name" name="decl_approved_name" value="{{ old('decl_approved_name', $elDecl['approved_name'] ?? '') }}" placeholder="Auto-uses Manager Name if blank">
                    <label for="decl_approved_date" style="margin-top: 4px;">Approved Date</label>
                    <input type="text" id="decl_approved_date" name="decl_approved_date" value="{{ old('decl_approved_date', $elDecl['approved_date'] ?? '') }}" placeholder="e.g. 14/12/2026">
                </div>
            </div>
        </div>
    </div>
</div>
