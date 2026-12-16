@php
    $isEdit = !empty($inspection);
    $elMeta = $electricalData['meta'] ?? [];
    $elGen  = $electricalData['general'] ?? [];
    $currentTemplate = old('checklist_template', $activeTemplate ?? 'electrical_ride');
@endphp

{{-- TEMPLATE SELECTION --}}
<h3 style="font-size: 15px; color: var(--sts-navy); font-weight: 700; margin-bottom: 10px; border-bottom: 2px solid var(--sts-gold); padding-bottom: 6px;">
    Inspection Checklist Format
</h3>
<div class="template-switcher">
    <label class="template-option {{ $currentTemplate === 'electrical_ride' ? 'is-active' : '' }}" id="tpl-card-electrical">
        <input type="radio" name="checklist_template" value="electrical_ride" {{ $currentTemplate === 'electrical_ride' ? 'checked' : '' }} onchange="switchChecklistTemplate('electrical_ride')">
        <div>
            <strong style="color: var(--sts-navy); display: block; font-size: 14px;">Electrical Amusement Ride — Full A-to-Z Checklist (ISST-CHK-EL-001)</strong>
            <span style="font-size: 12px; color: var(--sts-muted);">Sections 1–11: Documentation, Electrical, Control &amp; Safety, Mechanical, Frame Structure, Joints, Welding, Operational, Emergency, Measurements &amp; Declaration.</span>
        </div>
    </label>

    <label class="template-option {{ $currentTemplate === 'inflatable' ? 'is-active' : '' }}" id="tpl-card-inflatable">
        <input type="radio" name="checklist_template" value="inflatable" {{ $currentTemplate === 'inflatable' ? 'checked' : '' }} onchange="switchChecklistTemplate('inflatable')">
        <div>
            <strong style="color: var(--sts-navy); display: block; font-size: 14px;">Inflatable Amusement Device — 18-Point Checklist</strong>
            <span style="font-size: 12px; color: var(--sts-muted);">Standard 18-point inflatable slide / bounce house inspection checklist.</span>
        </div>
    </label>
</div>

{{-- SECTION 0: DOCUMENT & CERTIFICATE METADATA --}}
<h3 style="font-size: 15px; color: var(--sts-navy); font-weight: 700; margin-bottom: 12px; border-bottom: 2px solid var(--sts-gold); padding-bottom: 6px;">
    Certificate &amp; Document Control Metadata
</h3>
<div class="form-grid">
    <div class="form-group">
        <label for="reference_no">Certificate No. *</label>
        <div style="display: flex; gap: 8px;">
            <input type="text" id="reference_no" name="reference_no" value="{{ old('reference_no', $isEdit ? $inspection->reference_no : $suggestedRef) }}" placeholder="e.g. AK-MAM-24-26111/26113/2-AKC" required style="flex: 1;">
            @if(!$isEdit)
                <button type="button" class="btn btn-outline btn-sm" onclick="regenerateCertNo()" title="Auto generate Certificate Number" style="white-space: nowrap;">
                    &#8635; Auto Generate
                </button>
            @endif
        </div>
    </div>

    <div class="form-group">
        <label for="company_header_type">Official Company Print Branding *</label>
        <select id="company_header_type" name="company_header_type" required>
            <option value="sts" selected>
                INSPECTION SURVEILLANCE SAFETY TECHNICAL CO. FOR INSPECTION
            </option>
        </select>
    </div>

    <div class="form-group full">
        <label for="certificate_title">Certificate Title (Main Heading)</label>
        <input type="text"
               id="certificate_title"
               name="certificate_title"
               value="{{ old('certificate_title', $isEdit ? $inspection->certificate_title : 'CERTIFICATE OF THOROUGH EXAMINATION OF AN ELECTRICAL AMUSEMENT RIDE') }}"
               placeholder="Enter Certificate Main Heading">
    </div>

    <div class="form-group">
        <label for="document_no">Document No.</label>
        <input type="text" id="document_no" name="document_no" value="{{ old('document_no', $isEdit ? ($inspection->document_no ?: ($elMeta['document_no'] ?? 'ISST-CHK-EL-001')) : ($elMeta['document_no'] ?? 'ISST-CHK-EL-001')) }}" placeholder="e.g. ISST-CHK-EL-001">
    </div>

    <div class="form-group">
        <label for="checklist_revision">Revision</label>
        <input type="text" id="checklist_revision" name="checklist_revision" value="{{ old('checklist_revision', $elMeta['revision'] ?? '00') }}" placeholder="e.g. 00">
    </div>

    <div class="form-group">
        <label for="inspection_type">Inspection Type</label>
        @php $selType = old('inspection_type', $elMeta['inspection_type'] ?? 'Periodic'); @endphp
        <select id="inspection_type" name="inspection_type">
            @foreach($inspectionTypes as $type)
                <option value="{{ $type }}" {{ $selType === $type ? 'selected' : '' }}>{{ $type }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label for="service_category">Service Category</label>
        @php $selCat = old('service_category', $isEdit ? $inspection->service_category : '01 - Amusement Rides Inspection'); @endphp
        <select id="service_category" name="service_category">
            @foreach($categories as $category)
                <option value="{{ $category }}" {{ $selCat === $category ? 'selected' : '' }}>
                    {{ $category }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group full">
        <label for="applicable_standard">Applicable Standard (Checklist Header &amp; Certificate Reference)</label>
        <input type="text"
               id="applicable_standard"
               name="applicable_standard"
               value="{{ old('applicable_standard', $elMeta['applicable_standard'] ?? \App\Support\InspectionChecklists::DEFAULT_APPLICABLE_STANDARD) }}"
               placeholder="Saudi Technical Regulation for Amusement Parks, Games and Devices and applicable SASO-adopted standards.">
    </div>
</div>

{{-- SECTION 1: GENERAL INFORMATION (UNIFIED FOR CERTIFICATE & CHECKLIST) --}}
<h3 style="font-size: 15px; color: var(--sts-navy); font-weight: 700; margin: 24px 0 12px; border-bottom: 2px solid var(--sts-gold); padding-bottom: 6px;">
    SECTION 1 – GENERAL INFORMATION (Certificate Page 1 &amp; Checklist Sec 1)
</h3>
<div class="form-grid">
    <div class="form-group">
        <label for="applicant_name_address">Client / Owner Name (Applicant / Establishment)</label>
        <input type="text" id="applicant_name_address" name="applicant_name_address" value="{{ old('applicant_name_address', $isEdit ? $inspection->applicant_name_address : '') }}" placeholder="e.g. مؤسسة دسار الحجاز / Disar Al Hijaz Establishment">
    </div>

    <div class="form-group">
        <label for="amusement_park_name">Amusement Park Name</label>
        <input type="text" id="amusement_park_name" name="amusement_park_name" value="{{ old('amusement_park_name', $elGen['amusement_park_name'] ?? ($isEdit ? $inspection->place_of_inspection : '')) }}" placeholder="e.g. Al Madinah Winter Wonderland">
    </div>

    <div class="form-group">
        <label for="device_location">Inspection Location (Device Location)</label>
        <input type="text" id="device_location" name="device_location" value="{{ old('device_location', $isEdit ? $inspection->device_location : '') }}" placeholder="e.g. مهرجان خيمة المدينة / Riyadh Park">
    </div>

    <div class="form-group">
        <label for="permit_number">Permit Number</label>
        <input type="text" id="permit_number" name="permit_number" value="{{ old('permit_number', $isEdit ? $inspection->permit_number : '') }}" placeholder="e.g. 2608060108">
    </div>

    <div class="form-group">
        <label for="amusement_device_type">Ride Name / Type of Amusement Device</label>
        <input type="text" id="amusement_device_type" name="amusement_device_type" value="{{ old('amusement_device_type', $isEdit ? ($inspection->amusement_device_type ?? $inspection->equipment_name) : '') }}" placeholder="e.g. Carousel / Bumper Cars / Swing Ride">
    </div>

    <div class="form-group">
        <label for="series_type">Ride Type / Model (Series / Type)</label>
        <input type="text" id="series_type" name="series_type" value="{{ old('series_type', $isEdit ? $inspection->series_type : '') }}" placeholder="e.g. Electric Rotary Amusement Ride / Model X-200">
    </div>

    <div class="form-group">
        <label for="manufacturer_name_address">Manufacturer</label>
        <input type="text" id="manufacturer_name_address" name="manufacturer_name_address" value="{{ old('manufacturer_name_address', $isEdit ? $inspection->manufacturer_name_address : '') }}" placeholder="e.g. Zamperla / China">
    </div>

    <div class="form-group">
        <label for="serial_number">Serial Number</label>
        <input type="text" id="serial_number" name="serial_number" value="{{ old('serial_number', $isEdit ? ($inspection->serial_number ?? $inspection->equipment_id) : '') }}" placeholder="e.g. EL-RIDE-2024-009">
    </div>

    <div class="form-group">
        <label for="date_of_manufacture">Year of Manufacture</label>
        <input type="text" id="date_of_manufacture" name="date_of_manufacture" value="{{ old('date_of_manufacture', $isEdit ? $inspection->date_of_manufacture : '') }}" placeholder="e.g. 2022">
    </div>

    <div class="form-group">
        <label for="year_of_installation">Year of Installation</label>
        <input type="text" id="year_of_installation" name="year_of_installation" value="{{ old('year_of_installation', $elGen['year_of_installation'] ?? '') }}" placeholder="e.g. 2024">
    </div>

    <div class="form-group">
        <label for="maximum_users">Rated Capacity (Persons)</label>
        <input type="text" id="maximum_users" name="maximum_users" value="{{ old('maximum_users', $isEdit ? $inspection->maximum_users : '') }}" placeholder="e.g. 24">
    </div>

    <div class="form-group">
        <label for="rated_voltage">Rated Voltage</label>
        <input type="text" id="rated_voltage" name="rated_voltage" value="{{ old('rated_voltage', $elGen['rated_voltage'] ?? '') }}" placeholder="e.g. 380V / 220V 3-Phase">
    </div>

    <div class="form-group">
        <label for="rated_frequency">Rated Frequency</label>
        <input type="text" id="rated_frequency" name="rated_frequency" value="{{ old('rated_frequency', $elGen['rated_frequency'] ?? '') }}" placeholder="e.g. 60 Hz">
    </div>

    <div class="form-group">
        <label for="rated_power">Rated Power (kW)</label>
        <input type="text" id="rated_power" name="rated_power" value="{{ old('rated_power', $elGen['rated_power'] ?? '') }}" placeholder="e.g. 35 kW">
    </div>

    <div class="form-group">
        <label for="control_panel_id">Control Panel ID</label>
        <input type="text" id="control_panel_id" name="control_panel_id" value="{{ old('control_panel_id', $elGen['control_panel_id'] ?? '') }}" placeholder="e.g. CP-RIDE-01">
    </div>

    <div class="form-group">
        <label for="place_of_inspection">Place / City of Inspection</label>
        <input type="text" id="place_of_inspection" name="place_of_inspection" value="{{ old('place_of_inspection', $isEdit ? $inspection->place_of_inspection : '') }}" placeholder="e.g. Riyadh / Al Madinah / Jeddah">
    </div>

    <div class="form-group">
        <label for="inspection_date_display" style="color: var(--sts-navy); font-weight: 700;">Inspection Date (DD/MM/YYYY)</label>
        @include('inspections.partials.dmy-date-input', [
            'id' => 'inspection_date',
            'value' => old('inspection_date', $isEdit ? optional($inspection->inspection_date)->format('Y-m-d') : date('Y-m-d')),
        ])
    </div>

    <div class="form-group">
        <label for="examination_date_display">Date of Thorough Examination (DD/MM/YYYY)</label>
        @include('inspections.partials.dmy-date-input', [
            'id' => 'examination_date',
            'value' => old('examination_date', $isEdit ? optional($inspection->examination_date ?? $inspection->inspection_date)->format('Y-m-d') : date('Y-m-d')),
        ])
    </div>

    <div class="form-group">
        <label for="next_inspection_date_display" style="color: var(--sts-navy); font-weight: 700;">Inspection Expiry Date (DD/MM/YYYY)</label>
        @include('inspections.partials.dmy-date-input', [
            'id' => 'next_inspection_date',
            'value' => old('next_inspection_date', $isEdit ? optional($inspection->next_inspection_date)->format('Y-m-d') : ''),
        ])
    </div>

    <div class="form-group">
        <label for="validity_date">Certificate Validity Text (e.g. 25 / 4 / 2027)</label>
        <input type="text" id="validity_date" name="validity_date" value="{{ old('validity_date', $isEdit ? $inspection->validity_date : '') }}" placeholder="e.g. 14 / 12 / 2027">
    </div>
</div>

{{-- TECHNICAL CERTIFICATE EXTRAS & PHOTO --}}
<h3 style="font-size: 15px; color: var(--sts-navy); font-weight: 700; margin: 24px 0 12px; border-bottom: 2px solid var(--sts-gold); padding-bottom: 6px;">
    Ride Technical Specifications, QR Card &amp; Photo
</h3>
<div class="form-grid">
    <div class="form-group">
        <label for="equipment_type_header">Equipment Type Header (QR Verify Card)</label>
        <input type="text" id="equipment_type_header" name="equipment_type_header" value="{{ old('equipment_type_header', $isEdit ? ($inspection->equipment_type_header ?: ($elGen['equipment_type_header'] ?? 'Electrical Amusement Ride / لعبة كهربائية')) : 'Electrical Amusement Ride / لعبة كهربائية') }}" placeholder="e.g. Electrical Amusement Ride / لعبة كهربائية">
    </div>

    <div class="form-group">
        <label for="reference_standard">Reference Standard (Certificate Box)</label>
        <input type="text" id="reference_standard" name="reference_standard" value="{{ old('reference_standard', $isEdit ? $inspection->reference_standard : 'SASO / EN 13814') }}" placeholder="e.g. SASO / EN 13814">
    </div>

    <div class="form-group">
        <label for="device_category">Device Category</label>
        <input type="text" id="device_category" name="device_category" value="{{ old('device_category', $isEdit ? $inspection->device_category : 'Electrical Amusement Ride') }}" placeholder="e.g. Electrical Amusement Ride">
    </div>

    <div class="form-group">
        <label for="test_load_applied">Test / Load Applied</label>
        <input type="text" id="test_load_applied" name="test_load_applied" value="{{ old('test_load_applied', $isEdit ? $inspection->test_load_applied : 'Assessed & Tested') }}" placeholder="e.g. Assessed & Tested">
    </div>

    <div class="form-group">
        <label for="defects_alterations_repairs">Defects / Alterations / Repairs Summary (Page 1)</label>
        <input type="text" id="defects_alterations_repairs" name="defects_alterations_repairs" value="{{ old('defects_alterations_repairs', $isEdit ? ($inspection->defects_alterations_repairs ?? 'Checked') : 'Checked') }}" placeholder="e.g. Checked / None">
    </div>

    <div class="form-group">
        <label for="device_photo">Equipment / Ride Photo</label>
        <input type="file" id="device_photo" name="device_photo" accept="image/*">
        @if($isEdit && $inspection->device_photo && is_file(public_path($inspection->device_photo)))
            <div style="margin-top: 6px;">
                <img src="{{ asset($inspection->device_photo) }}" alt="Device Photo" style="max-height: 80px; border-radius: 4px; border: 1px solid var(--sts-border);">
                <small style="display: block; color: var(--sts-muted);">Current photo. Choose a new file to replace.</small>
            </div>
        @endif
    </div>

    <div class="form-group full">
        <label for="device_specifications">Ride / Device Specifications (Page 1)</label>
        <textarea id="device_specifications" name="device_specifications" rows="4" placeholder="Enter ride dimensions, drive type, electrical rating, capacity, safety systems...">{{ old('device_specifications', $isEdit ? $inspection->device_specifications : '') }}</textarea>
    </div>
</div>

{{-- SIGNATURES & CERTIFICATE DECLARATION FIELDS --}}
<h3 style="font-size: 15px; color: var(--sts-navy); font-weight: 700; margin: 24px 0 12px; border-bottom: 2px solid var(--sts-gold); padding-bottom: 6px;">
    Inspector &amp; Authorized Signatory Details
</h3>
<div class="form-grid" style="margin-bottom: 24px;">
    <div class="form-group">
        <label for="inspector_name">Inspector Name (Prepared By)</label>
        <input type="text" id="inspector_name" name="inspector_name" value="{{ old('inspector_name', $isEdit ? $inspection->inspector_name : auth()->user()?->name) }}" placeholder="e.g. Mohammad Almansour">
    </div>

    <div class="form-group">
        <label for="inspector_title">Inspector Job Title</label>
        <input type="text" id="inspector_title" name="inspector_title" value="{{ old('inspector_title', $isEdit ? ($inspection->inspector_title ?? 'Inspection Engineer') : 'Inspection Engineer') }}" placeholder="e.g. Inspection Engineer">
    </div>

    <div class="form-group">
        <label for="certification_date">Certification Date</label>
        <input type="text" id="certification_date" name="certification_date" value="{{ old('certification_date', $isEdit ? $inspection->certification_date : date('M j, Y')) }}" placeholder="e.g. Dec 14, 2026">
    </div>

    <div class="form-group">
        <label for="branch_manager_name">Approved By (Technical / Branch Manager)</label>
        <input type="text" id="branch_manager_name" name="branch_manager_name" value="{{ old('branch_manager_name', $isEdit ? ($inspection->branch_manager_name ?? 'Engineer Adnan Bajwa') : 'Engineer Adnan Bajwa') }}" placeholder="e.g. Engineer Adnan Bajwa">
    </div>

    <div class="form-group">
        <label for="branch_manager_title">Approver Job Title</label>
        <input type="text" id="branch_manager_title" name="branch_manager_title" value="{{ old('branch_manager_title', $isEdit ? ($inspection->branch_manager_title ?? 'Technical Manager') : 'Technical Manager') }}" placeholder="e.g. Technical Manager">
    </div>

    <div class="form-group">
        <label for="overall_status">Certificate Overall Status</label>
        @php $ovStatus = old('overall_status', $isEdit ? $inspection->overall_status : 'Passed'); @endphp
        <select id="overall_status" name="overall_status" onchange="onOverallStatusChange(this.value)">
            <option value="Passed" {{ $ovStatus === 'Passed' ? 'selected' : '' }}>Passed (Satisfactory / Safe)</option>
            <option value="Conditional" {{ $ovStatus === 'Conditional' ? 'selected' : '' }}>Conditional</option>
            <option value="Failed" {{ $ovStatus === 'Failed' ? 'selected' : '' }}>Failed (Unsafe)</option>
        </select>
    </div>

    <div class="form-group full">
        <label for="certification_text">Certificate Declaration Statement</label>
        <textarea id="certification_text" name="certification_text" rows="3">{{ old('certification_text', $isEdit ? ($inspection->certification_text ?? $defaultCertText) : $defaultCertText) }}</textarea>
    </div>
</div>

{{-- PANEL 1: FULL ELECTRICAL AMUSEMENT RIDE A-TO-Z CHECKLIST --}}
<div id="panel-electrical-checklist" style="{{ $currentTemplate === 'electrical_ride' ? '' : 'display:none;' }}">
    @include('inspections.partials.electrical-checklist')
</div>

{{-- PANEL 2: LEGACY 18-POINT INFLATABLE CHECKLIST --}}
<div id="panel-inflatable-checklist" style="{{ $currentTemplate === 'inflatable' ? '' : 'display:none;' }}">
    <div style="display: flex; justify-content: space-between; align-items: center; margin: 28px 0 12px; border-bottom: 2px solid var(--sts-gold); padding-bottom: 6px;">
        <h3 style="font-size: 15px; color: var(--sts-navy); font-weight: 700; margin: 0;">
            Technical &amp; Safety Checklist — 18 Examination Sections (Inflatable)
        </h3>
        <button type="button" class="btn btn-outline btn-sm" onclick="setAllLegacyFindings('Satisfactory')">
            Set All to "Satisfactory"
        </button>
    </div>

    <div class="table-wrap" style="margin-bottom: 20px;">
        <table>
            <thead>
                <tr>
                    <th style="width: 35%;">Section</th>
                    <th style="width: 25%;">Deficiencies / Findings</th>
                    <th style="width: 40%;">Corrective Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($checklist as $idx => $item)
                    @php
                        $f = old('checklist_finding.' . $idx, $item['finding'] ?? 'Satisfactory');
                        $a = old('checklist_action.' . $idx, $item['action'] ?? '');
                    @endphp
                    <tr>
                        <td>
                            <strong>{{ $item['section'] ?? '' }}</strong>
                            <input type="hidden" name="checklist_section[]" value="{{ $item['section'] ?? '' }}">
                        </td>
                        <td>
                            <select name="checklist_finding[]" class="finding-select" style="width: 100%; padding: 6px; border-radius: 4px; border: 1px solid var(--sts-border);">
                                <option value="Satisfactory" {{ $f === 'Satisfactory' ? 'selected' : '' }}>Satisfactory</option>
                                <option value="Unsatisfactory" {{ $f === 'Unsatisfactory' ? 'selected' : '' }}>Unsatisfactory</option>
                                <option value="Not Applicable" {{ $f === 'Not Applicable' ? 'selected' : '' }}>Not Applicable</option>
                                <option value="Action Required" {{ $f === 'Action Required' ? 'selected' : '' }}>Action Required</option>
                            </select>
                        </td>
                        <td>
                            <input type="text" name="checklist_action[]" value="{{ $a }}" placeholder="Leave blank if satisfactory" style="width: 100%; padding: 6px; border-radius: 4px; border: 1px solid var(--sts-border);">
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
function switchChecklistTemplate(tpl) {
    const elPanel = document.getElementById('panel-electrical-checklist');
    const infPanel = document.getElementById('panel-inflatable-checklist');
    const elCard = document.getElementById('tpl-card-electrical');
    const infCard = document.getElementById('tpl-card-inflatable');

    if (tpl === 'electrical_ride') {
        elPanel.style.display = '';
        infPanel.style.display = 'none';
        elCard.classList.add('is-active');
        infCard.classList.remove('is-active');
    } else {
        elPanel.style.display = 'none';
        infPanel.style.display = '';
        elCard.classList.remove('is-active');
        infCard.classList.add('is-active');
    }
}

function setAllLegacyFindings(val) {
    document.querySelectorAll('.finding-select').forEach(function (sel) {
        sel.value = val;
    });
}

function updateChecklistCounters() {
    let total = 0, ok = 0, ng = 0, na = 0;

    document.querySelectorAll('.chk-section-card[data-section-key]').forEach(function (card) {
        const key = card.dataset.sectionKey;
        let sOk = 0, sNg = 0, sNa = 0;

        card.querySelectorAll('.chk-item-row').forEach(function (row) {
            total++;
            const checked = row.querySelector('.chk-status-radio:checked');
            const val = checked ? checked.value : 'OK';

            row.classList.remove('row-ng', 'row-na');
            if (val === 'OK') { ok++; sOk++; }
            else if (val === 'NG') { ng++; sNg++; row.classList.add('row-ng'); }
            else { na++; sNa++; row.classList.add('row-na'); }
        });

        const badge = document.getElementById('sec-stat-' + key);
        if (badge) {
            badge.textContent = 'OK: ' + sOk + (sNg > 0 ? ' | NG: ' + sNg : '') + (sNa > 0 ? ' | N/A: ' + sNa : '');
            badge.className = 'chk-pill-stat ' + (sNg > 0 ? 'is-ng' : 'is-ok');
        }
    });

    const elT = document.getElementById('chk-total-count');
    const elO = document.getElementById('chk-ok-count');
    const elG = document.getElementById('chk-ng-count');
    const elA = document.getElementById('chk-na-count');
    if (elT) elT.textContent = total;
    if (elO) elO.textContent = ok;
    if (elG) elG.textContent = ng;
    if (elA) elA.textContent = na;
}

function onChecklistStatusChange(radio) {
    const row = radio.closest('.chk-item-row');
    const remark = row ? row.querySelector('.chk-remark-input') : null;
    if (remark) {
        remark.placeholder = radio.value === 'NG' ? 'Describe defect / observation...' : 'Optional note';
    }
    updateChecklistCounters();
}

function setSectionChecklistStatus(secKey, statusVal) {
    const card = document.getElementById('sec-' + secKey);
    if (!card) return;
    card.querySelectorAll('.chk-status-radio[value="' + statusVal + '"]').forEach(function (r) {
        r.checked = true;
    });
    updateChecklistCounters();
}

function setGlobalChecklistStatus(statusVal) {
    document.querySelectorAll('#electrical-checklist-wrapper .chk-status-radio[value="' + statusVal + '"]').forEach(function (r) {
        r.checked = true;
    });
    updateChecklistCounters();
}

function toggleChecklistSection(secKey) {
    const body = document.getElementById('body-' + secKey);
    const btn = document.getElementById('btn-collapse-' + secKey);
    if (!body) return;
    const collapsed = body.classList.toggle('is-collapsed');
    if (btn) btn.textContent = collapsed ? 'Expand' : 'Collapse';
}

function toggleAllChecklistSections(collapse) {
    document.querySelectorAll('.chk-section-body').forEach(function (body) {
        body.classList.toggle('is-collapsed', collapse);
    });
    document.querySelectorAll('[id^="btn-collapse-"]').forEach(function (btn) {
        btn.textContent = collapse ? 'Expand' : 'Collapse';
    });
}

function renumberNonConformityRows() {
    const rows = document.querySelectorAll('#nc-tbody tr');
    rows.forEach(function (tr, idx) {
        const numCell = tr.querySelector('.nc-row-num');
        if (numCell) numCell.innerHTML = '<strong>' + (idx + 1) + '</strong>';
        tr.querySelectorAll('input, select').forEach(function (el) {
            if (el.name) {
                el.name = el.name.replace(/el_non_conformities\[\d+\]/, 'el_non_conformities[' + idx + ']');
            }
        });
    });
}

function addNonConformityRow(defectText = '', actionText = '', risk = '') {
    const tbody = document.getElementById('nc-tbody');
    if (!tbody) return;
    const idx = tbody.querySelectorAll('tr').length;
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td class="nc-row-num"><strong>${idx + 1}</strong></td>
        <td><input type="text" name="el_non_conformities[${idx}][defect]" value="" placeholder="Describe defect or non-conformity" style="padding: 6px 10px; font-size: 13px;"></td>
        <td>
            <select name="el_non_conformities[${idx}][risk_level]" style="padding: 6px 8px; font-size: 13px;">
                <option value="">—</option>
                <option value="Low">Low</option>
                <option value="Medium">Medium</option>
                <option value="High">High</option>
                <option value="Critical">Critical</option>
            </select>
        </td>
        <td><input type="text" name="el_non_conformities[${idx}][action]" value="" placeholder="Corrective action required" style="padding: 6px 10px; font-size: 13px;"></td>
        <td>
            <select name="el_non_conformities[${idx}][closure_status]" style="padding: 6px 8px; font-size: 13px;">
                <option value="">—</option>
                <option value="Open" selected>Open</option>
                <option value="In Progress">In Progress</option>
                <option value="Closed">Closed</option>
                <option value="Verified">Verified</option>
            </select>
        </td>
        <td style="text-align: center;">
            <button type="button" class="btn btn-outline btn-sm" onclick="removeNonConformityRow(this)" title="Remove row">&times;</button>
        </td>
    `;
    tbody.appendChild(tr);
    if (defectText) tr.querySelector('input[name*="[defect]"]').value = defectText;
    if (actionText) tr.querySelector('input[name*="[action]"]').value = actionText;
    if (risk) tr.querySelector('select[name*="[risk_level]"]').value = risk;
}

function removeNonConformityRow(btn) {
    const tbody = document.getElementById('nc-tbody');
    if (!tbody || tbody.querySelectorAll('tr').length <= 1) return;
    btn.closest('tr').remove();
    renumberNonConformityRows();
}

function importNgToNonConformities() {
    const tbody = document.getElementById('nc-tbody');
    if (!tbody) return;

    const existingDefects = Array.from(tbody.querySelectorAll('input[name*="[defect]"]'))
        .map(function (inp) { return inp.value.trim(); });

    let added = 0;
    document.querySelectorAll('.chk-item-row').forEach(function (row) {
        const ngRadio = row.querySelector('.chk-status-radio[value="NG"]:checked');
        if (!ngRadio) return;

        const itemText = row.dataset.itemText || '';
        const remarkInp = row.querySelector('.chk-remark-input');
        const remark = remarkInp ? remarkInp.value.trim() : '';
        const label = remark ? (itemText + ' — ' + remark) : itemText;

        if (existingDefects.includes(label)) return;

        // Reuse first empty row if available
        const emptyRow = Array.from(tbody.querySelectorAll('tr')).find(function (tr) {
            const d = tr.querySelector('input[name*="[defect]"]');
            return d && d.value.trim() === '';
        });

        if (emptyRow) {
            emptyRow.querySelector('input[name*="[defect]"]').value = label;
            emptyRow.querySelector('select[name*="[risk_level]"]').value = 'High';
            emptyRow.querySelector('select[name*="[closure_status]"]').value = 'Open';
        } else {
            addNonConformityRow(label, '', 'High');
        }
        existingDefects.push(label);
        added++;
    });

    if (added === 0) {
        alert('No new NG items found to import (or they are already listed in Section 9).');
    } else {
        document.getElementById('sec-nonconformities').scrollIntoView({ behavior: 'smooth' });
    }
}

function onResultOptionChange(radio) {
    document.querySelectorAll('.chk-result-card').forEach(function (card) {
        card.classList.remove('is-selected');
    });
    radio.closest('.chk-result-card').classList.add('is-selected');

    const statusSelect = document.getElementById('overall_status');
    if (statusSelect) {
        if (radio.value === 'SATISFACTORY') statusSelect.value = 'Passed';
        else if (radio.value === 'UNSATISFACTORY') statusSelect.value = 'Failed';
        else statusSelect.value = 'Conditional';
    }
}

function onOverallStatusChange(val) {
    const map = { Passed: 'SATISFACTORY', Conditional: 'CONDITIONAL', Failed: 'UNSATISFACTORY' };
    const targetVal = map[val];
    if (!targetVal) return;
    const radio = document.querySelector('input[name="el_result_status"][value="' + targetVal + '"]');
    if (radio) {
        radio.checked = true;
        document.querySelectorAll('.chk-result-card').forEach(function (card) {
            card.classList.remove('is-selected');
        });
        radio.closest('.chk-result-card').classList.add('is-selected');
    }
}

function regenerateCertNo() {
    const currentVal = document.getElementById('reference_no').value || '';
    const match = currentVal.match(/AK-MAM-(\d+)-(\d+)\/(\d+)\/(\d+)-([A-Za-z0-9]+)/i);
    if (match) {
        const nextItem = parseInt(match[4], 10) + 1;
        document.getElementById('reference_no').value = `AK-MAM-${match[1]}-${match[2]}/${match[3]}/${nextItem}-${match[5]}`;
    } else {
        document.getElementById('reference_no').value = '{{ $suggestedRef }}';
    }
}

document.addEventListener('DOMContentLoaded', function () {
    updateChecklistCounters();
});
</script>
