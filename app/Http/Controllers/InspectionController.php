<?php

namespace App\Http\Controllers;

use App\Models\Inspection;
use App\Support\InspectionChecklists;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class InspectionController extends Controller
{
    public function index(Request $request)
    {
        $query = Inspection::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('reference_no', 'like', "%{$search}%")
                  ->orWhere('applicant_name_address', 'like', "%{$search}%")
                  ->orWhere('client_name', 'like', "%{$search}%")
                  ->orWhere('amusement_device_type', 'like', "%{$search}%")
                  ->orWhere('device_location', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('overall_status', $request->input('status'));
        }

        $inspections = $query->latest('inspection_date')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('inspections.index', compact('inspections'));
    }

    public function create()
    {
        Inspection::ensureSchemaColumns();

        return view('inspections.create', [
            'inspection'          => null,
            'categories'          => Inspection::serviceCategories(),
            'suggestedRef'        => Inspection::generateCertificateNumber(),
            'checklistSections'   => Inspection::defaultSections(),
            'defaultCertText'     => Inspection::defaultCertificationText(),
            'checklist'           => Inspection::defaultChecklist(),
            'electricalSections'  => InspectionChecklists::electricalSections(),
            'electricalData'      => InspectionChecklists::defaultElectricalData(),
            'resultOptions'       => InspectionChecklists::resultOptions(),
            'inspectionTypes'     => InspectionChecklists::inspectionTypes(),
            'activeTemplate'      => old('checklist_template', 'electrical_ride'),
        ]);
    }

    public function store(Request $request)
    {
        Inspection::ensureSchemaColumns();

        if (!$request->filled('reference_no')) {
            $request->merge(['reference_no' => Inspection::generateCertificateNumber()]);
        }

        $validated = $this->validateInspection($request);
        $payload = $this->buildInspectionPayload($request, $validated);
        $payload['user_id'] = auth()->id();

        $inspection = Inspection::create($payload);

        return redirect()
            ->route('inspections.show', $inspection)
            ->with('success', 'Technical & Safety Inspection Certificate & Checklist created successfully.');
    }

    public function show(Inspection $inspection)
    {
        return view('inspections.show', [
            'inspection'         => $inspection,
            'electricalSections' => InspectionChecklists::electricalSections(),
            'electricalData'     => $inspection->structured_checklist,
            'resultOptions'      => InspectionChecklists::resultOptions(),
        ]);
    }

    public function edit(Inspection $inspection)
    {
        Inspection::ensureSchemaColumns();

        $legacyChecklist = !empty($inspection->flat_checklist_items)
            ? $inspection->flat_checklist_items
            : Inspection::defaultChecklist();

        $defaultTemplate = $inspection->isElectricalRide() ? 'electrical_ride' : 'inflatable';

        return view('inspections.edit', [
            'inspection'          => $inspection,
            'categories'          => Inspection::serviceCategories(),
            'suggestedRef'        => $inspection->reference_no,
            'checklistSections'   => Inspection::defaultSections(),
            'defaultCertText'     => Inspection::defaultCertificationText(),
            'checklist'           => $legacyChecklist,
            'electricalSections'  => InspectionChecklists::electricalSections(),
            'electricalData'      => $inspection->structured_checklist,
            'resultOptions'       => InspectionChecklists::resultOptions(),
            'inspectionTypes'     => InspectionChecklists::inspectionTypes(),
            'activeTemplate'      => old('checklist_template', $defaultTemplate),
        ]);
    }

    public function update(Request $request, Inspection $inspection)
    {
        Inspection::ensureSchemaColumns();

        $validated = $this->validateInspection($request, $inspection->id);
        $payload = $this->buildInspectionPayload($request, $validated, $inspection);

        $inspection->update($payload);

        return redirect()
            ->route('inspections.show', $inspection)
            ->with('success', 'Technical & Safety Inspection Certificate & Checklist updated successfully.');
    }

    public function destroy(Inspection $inspection)
    {
        if ($inspection->device_photo && is_file(public_path($inspection->device_photo))) {
            File::delete(public_path($inspection->device_photo));
        }

        $inspection->delete();

        return redirect()
            ->route('inspections.index')
            ->with('success', 'Inspection report deleted.');
    }

    public function print(Inspection $inspection)
    {
        return view('inspections.print', [
            'inspection'         => $inspection,
            'electricalSections' => InspectionChecklists::electricalSections(),
            'electricalData'     => $inspection->structured_checklist,
            'resultOptions'      => InspectionChecklists::resultOptions(),
        ]);
    }

    public function verify(Request $request, ?string $identifier = null)
    {
        $target = trim((string) ($identifier ?: ($request->query('id') ?: $request->query('ref'))));

        if ($target === '') {
            return response()->view('inspections.verify-not-found', ['identifier' => null], 404);
        }

        $query = Inspection::query();
        if (ctype_digit($target)) {
            $query->where('id', (int) $target)->orWhere('reference_no', $target);
        } else {
            $query->where('reference_no', $target);
        }

        $inspection = $query->first();
        if (!$inspection) {
            return response()->view('inspections.verify-not-found', ['identifier' => $target], 404);
        }

        return view('inspections.verify', compact('inspection'));
    }

    /**
     * Build clean payload for both store and update while maintaining schema compatibility.
     */
    private function buildInspectionPayload(Request $request, array $validated, ?Inspection $existing = null): array
    {
        $photoPath = $this->handlePhotoUpload($request, $existing?->device_photo);
        if ($photoPath !== null) {
            $validated['device_photo'] = $photoPath;
        }

        $template = $request->input('checklist_template', 'electrical_ride');
        if (!in_array($template, ['electrical_ride', 'inflatable'], true)) {
            $template = 'electrical_ride';
        }

        $hasChecklistDataCol = Schema::hasColumn('inspections', 'checklist_data');
        $hasTemplateCol = Schema::hasColumn('inspections', 'checklist_template');

        if ($template === 'electrical_ride') {
            $structuredData = InspectionChecklists::fromRequest($request);
            if (!empty($validated['equipment_type_header'])) {
                $structuredData['general']['equipment_type_header'] = $validated['equipment_type_header'];
            }
            $flatChecklist = InspectionChecklists::toLegacyFlatChecklist($structuredData);

            if ($hasChecklistDataCol) {
                $validated['checklist_data'] = $structuredData;
                $validated['checklist_items'] = $flatChecklist;
            } else {
                $validated['checklist_items'] = [
                    '__structured' => true,
                    'data'         => $structuredData,
                    'flat'         => $flatChecklist,
                ];
            }

            if ($hasTemplateCol) {
                $validated['checklist_template'] = 'electrical_ride';
            }

            $validated['overall_status'] = InspectionChecklists::mapResultToOverallStatus(
                $structuredData['result']['status'] ?? 'SATISFACTORY',
                $validated['overall_status'] ?? null
            );

            if (!empty($structuredData['result']['technical_remarks'])) {
                $validated['findings'] = $structuredData['result']['technical_remarks'];
            }

            if (empty($validated['reference_standard']) && !empty($structuredData['meta']['applicable_standard'])) {
                $validated['reference_standard'] = mb_substr($structuredData['meta']['applicable_standard'], 0, 255);
            }

            if (empty($validated['place_of_inspection']) && !empty($structuredData['general']['amusement_park_name'])) {
                $validated['place_of_inspection'] = mb_substr($structuredData['general']['amusement_park_name'], 0, 255);
            }

            if (empty($validated['inspector_name']) && !empty($structuredData['declaration']['prepared_name'])) {
                $validated['inspector_name'] = mb_substr($structuredData['declaration']['prepared_name'], 0, 255);
            }
            if (empty($validated['branch_manager_name']) && !empty($structuredData['declaration']['approved_name'])) {
                $validated['branch_manager_name'] = mb_substr($structuredData['declaration']['approved_name'], 0, 255);
            }
        } else {
            $checklist = [];
            $sections = $request->input('checklist_section', []);
            $findings = $request->input('checklist_finding', []);
            $actions  = $request->input('checklist_action', []);

            if (is_array($sections)) {
                foreach ($sections as $index => $section) {
                    $checklist[] = [
                        'section' => (string) $section,
                        'finding' => (string) ($findings[$index] ?? 'Satisfactory'),
                        'action'  => (string) ($actions[$index] ?? ''),
                    ];
                }
            }

            $validated['checklist_items'] = $checklist;
            if ($hasTemplateCol) {
                $validated['checklist_template'] = 'inflatable';
            }
        }

        // Sync dashboard & certificate compatibility fields
        if (empty($validated['inspection_date'])) {
            $validated['inspection_date'] = $validated['examination_date'] ?? $existing?->inspection_date ?? now()->toDateString();
        }
        if (empty($validated['examination_date'])) {
            $validated['examination_date'] = $validated['inspection_date'];
        }

        $validated['company_header_type'] = $validated['company_header_type'] ?? 'sts';
        $validated['client_name'] = $validated['applicant_name_address'] ?? $existing?->client_name ?? 'Client';
        $validated['site_location'] = $validated['device_location'] ?? $existing?->site_location ?? 'Location';
        $validated['equipment_name'] = $validated['amusement_device_type'] ?? $existing?->equipment_name ?? 'Amusement Ride';
        $validated['equipment_id'] = $validated['serial_number'] ?? $existing?->equipment_id;
        $validated['service_category'] = $validated['service_category']
            ?? ($template === 'electrical_ride' ? '01 - Amusement Rides Inspection' : '11 - Inflatable Games Inspection');

        // Final safeguard: never attempt to write columns missing from the current database table
        try {
            $existingColumns = Schema::getColumnListing('inspections');
            if (!empty($existingColumns)) {
                $validated = array_intersect_key($validated, array_flip($existingColumns));
            }
        } catch (\Throwable $e) {
            // Leave payload intact if column listing is unavailable
        }

        return $validated;
    }

    private function handlePhotoUpload(Request $request, ?string $existingPhoto = null): ?string
    {
        if (!$request->hasFile('device_photo')) {
            return null;
        }

        $file = $request->file('device_photo');
        if (!$file->isValid()) {
            return null;
        }

        if ($existingPhoto && is_file(public_path($existingPhoto))) {
            File::delete(public_path($existingPhoto));
        }

        $uploadDir = public_path('uploads/inspections');
        if (!File::isDirectory($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true, true);
        }

        $ext = $file->getClientOriginalExtension() ?: 'jpg';
        $fileName = 'device_' . time() . '_' . uniqid() . '.' . $ext;
        $file->move($uploadDir, $fileName);

        return 'uploads/inspections/' . $fileName;
    }

    private function validateInspection(Request $request, ?int $ignoreId = null): array
    {
        foreach (['examination_date', 'inspection_date', 'next_inspection_date'] as $dateField) {
            $val = $request->input($dateField);
            if (is_string($val) && preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', trim($val), $m)) {
                $request->merge([
                    $dateField => sprintf('%04d-%02d-%02d', (int) $m[3], (int) $m[2], (int) $m[1]),
                ]);
            }
        }

        $uniqueRule = 'unique:inspections,reference_no';
        if ($ignoreId) {
            $uniqueRule .= ',' . $ignoreId;
        }

        return $request->validate([
            'reference_no' => ['required', 'string', 'max:255', $uniqueRule],
            'certificate_title' => ['nullable', 'string', 'max:255'],
            'device_location' => ['nullable', 'string', 'max:255'],
            'permit_number' => ['nullable', 'string', 'max:255'],
            'applicant_name_address' => ['nullable', 'string', 'max:255'],
            'manufacturer_name_address' => ['nullable', 'string', 'max:255'],
            'examination_date' => ['nullable', 'date'],
            'amusement_device_type' => ['nullable', 'string', 'max:255'],
            'equipment_type_header' => ['nullable', 'string', 'max:255'],
            'reference_standard' => ['nullable', 'string', 'max:255'],
            'place_of_inspection' => ['nullable', 'string', 'max:255'],
            'maximum_users' => ['nullable', 'string', 'max:255'],
            'date_of_manufacture' => ['nullable', 'string', 'max:255'],
            'serial_number' => ['nullable', 'string', 'max:255'],
            'device_category' => ['nullable', 'string', 'max:255'],
            'series_type' => ['nullable', 'string', 'max:255'],
            'test_load_applied' => ['nullable', 'string', 'max:255'],
            'device_specifications' => ['nullable', 'string'],
            'device_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'defects_alterations_repairs' => ['nullable', 'string', 'max:255'],
            'validity_date' => ['nullable', 'string', 'max:255'],
            'certification_text' => ['nullable', 'string'],
            'inspector_name' => ['nullable', 'string', 'max:255'],
            'inspector_title' => ['nullable', 'string', 'max:255'],
            'certification_date' => ['nullable', 'string', 'max:255'],
            'branch_manager_name' => ['nullable', 'string', 'max:255'],
            'branch_manager_title' => ['nullable', 'string', 'max:255'],
            'document_no' => ['nullable', 'string', 'max:255'],
            'company_header_type' => ['nullable', 'string', 'in:tuv_sud,sts'],
            'checklist_template' => ['nullable', 'string', 'in:electrical_ride,inflatable'],
            'overall_status' => ['nullable', 'in:Passed,Conditional,Failed'],
            'service_category' => ['nullable', 'string', 'max:255'],
            'inspection_date'  => ['nullable', 'date'],
            'next_inspection_date' => ['nullable', 'date'],
        ]);
    }
}
