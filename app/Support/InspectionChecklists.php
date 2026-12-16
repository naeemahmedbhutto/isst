<?php

namespace App\Support;

use Illuminate\Http\Request;

class InspectionChecklists
{
    public const COMPANY_NAME_EN = 'INSPECTION SURVEILLANCE SAFETY TECHNICAL CO. FOR INSPECTION';
    public const COMPANY_NAME_SHORT = 'INSPECTION SURVEILLANCE SAFETY TECHNICAL';
    public const COMPANY_NAME_AR = 'شركة المراقبة والسلامة الفنية للفحص';
    public const COMPANY_CR = '7055544238';
    public const COMPANY_ADDRESS_EN = 'Wadi Laban, Makkah Road, Office No. 1, First Floor, Riyadh, Kingdom of Saudi Arabia';
    public const COMPANY_ADDRESS_AR = 'وادي لبن، طريق مكة، مكتب رقم ١، الدور الأول، الرياض، المملكة العربية السعودية';
    public const COMPANY_PHONE = '+966 59 247 2531 / +966 53 007 2322';
    public const COMPANY_EMAIL = 'adnanmanager18@gmail.com';
    public const DEFAULT_DOCUMENT_NO = 'ISST-CHK-EL-001';
    public const DEFAULT_REVISION = '00';
    public const DEFAULT_APPLICABLE_STANDARD = 'Saudi Technical Regulation for Amusement Parks, Games and Devices and applicable SASO-adopted standards.';

    /**
     * Master A-to-Z Electrical Amusement Ride checklist sections (Sections 2 to 7).
     * Covers Documentation, Electrical, Control/Safety, Mechanical/Frame/Joints/Welding,
     * Operational Testing, and Passenger/Public/Emergency Safety.
     */
    public static function electricalSections(): array
    {
        return [
            'documentation' => [
                'number' => 2,
                'title'  => 'SECTION 2 – DOCUMENTATION REVIEW',
                'short'  => 'Documentation Review',
                'badge'  => 'Docs & Records',
                'items'  => [
                    "Manufacturer's technical manual available",
                    'Ride design and technical drawings available',
                    'Electrical circuit diagrams available',
                    "Manufacturer's declaration of conformity available",
                    'Previous inspection certificate reviewed',
                    'Maintenance records available',
                    'Daily operational inspection records available',
                    'Equipment identification and serial number verified',
                    'Emergency and rescue procedure available',
                    "Manufacturer's operating limitations available",
                    'Operator training and authorization records verified',
                    'Structural / NDT (weld & critical joint) inspection records reviewed where applicable',
                ],
            ],
            'electrical' => [
                'number' => 3,
                'title'  => 'SECTION 3 – ELECTRICAL SYSTEM INSPECTION',
                'short'  => 'Electrical System',
                'badge'  => 'Power, Panels, Earthing & Drives',
                'items'  => [
                    'Main electrical power supply condition',
                    'Electrical distribution panel condition',
                    'Main isolator switch condition',
                    'Circuit breakers correctly installed and rated',
                    'Overload protection provided',
                    'Short-circuit protection provided',
                    'Earth leakage protection / RCD where required',
                    'Earthing and bonding connections verified',
                    'Earth continuity test performed',
                    'Insulation resistance test performed',
                    'Electrical cable insulation condition',
                    'Cable routing and mechanical protection',
                    'Cable glands and terminal connections secure',
                    'Electrical enclosures properly closed',
                    'Protection against water and dust ingress',
                    'No exposed live electrical parts',
                    'Electrical connections free from overheating signs',
                    'Control wiring properly identified',
                    'Motors and electrical drives inspected',
                    'Electrical panel ventilation adequate',
                    'Emergency electrical isolation accessible',
                    'Warning labels and electrical hazard signs provided',
                    'Phase sequence, voltage balance and phase-failure protection verified',
                    'Variable Frequency Drives (VFD / Inverters), soft starters and contactors inspected',
                    'Slip rings, collector brushes, festoon cables or rotating power feeds inspected',
                    'Surge protection devices (SPD) and lightning/grounding grid condition checked',
                    'Ride decorative/safety lighting and low-voltage (24V/12V) transformers checked',
                    'Lockout / Tagout (LOTO) provision on main power disconnect verified',
                ],
            ],
            'control_safety' => [
                'number' => 4,
                'title'  => 'SECTION 4 – CONTROL SYSTEM AND SAFETY DEVICES',
                'short'  => 'Control & Safety Devices',
                'badge'  => 'E-Stop, Interlocks & PLC',
                'items'  => [
                    'Main start/stop control functional',
                    'Emergency stop buttons operational',
                    'Emergency stop accessible to operator',
                    'Safety interlocks functional',
                    'Limit switches functional',
                    'Position sensors functional',
                    'Safety relay / safety controller verified',
                    'Automatic shutdown function tested',
                    'Restart prevention after power failure verified',
                    'Control panel indicators and alarms functional',
                    'Manual override controlled and secured',
                    'Control system failure response verified',
                    'PLC / control cabinet internal wiring, fuses and fault diagnostics checked',
                    'Restraint-closed interlocks verified (ride cannot start unless restraints are locked)',
                    'Speed / overspeed monitoring and anti-collision sensors functional (where applicable)',
                    'Operator hold-to-run / dead-man control and pre-start audible warning alarm functional',
                ],
            ],
            'mechanical_structural' => [
                'number' => 5,
                'title'  => 'SECTION 5 – MECHANICAL, FRAME STRUCTURE, JOINTS & WELDING SAFETY',
                'short'  => 'Mechanical, Frame, Joints & Welding',
                'badge'  => 'Structure, Welds, Joints & Drives',
                'items'  => [
                    'Main supporting structure inspected',
                    'Structural members free from visible cracks',
                    'Bolts, nuts and fasteners secure',
                    'Welded joints visually inspected',
                    'Corrosion and deterioration checked',
                    'Foundations and anchoring inspected',
                    'Rotating components and bearings checked',
                    'Mechanical drive system inspected',
                    'Braking system inspected',
                    'Passenger restraint system inspected',
                    'Safety barriers and guards installed',
                    'Moving parts protected against access',
                    'Abnormal vibration and noise checked',
                    'Access platforms and stairs safe',
                    'Frame Structure: Main columns, trusses, arms, base frame and gusset plates free from bending, buckling or deformation',
                    'Frame Structure: Foundation anchor bolts, base plates, leveling jacks, outriggers and ground pads properly seated and leveled',
                    'Joints: Bolted structural joints checked for proper grade bolts, lock washers, torque witness marks and no elongation/shearing',
                    'Joints: Pin joints, clevis pins, pivot shafts and hinge connections inspected for wear, play and retaining clips/cotter pins',
                    'Welding: Critical load-bearing welds inspected for cracks, undercut, porosity, incomplete fusion, spatter or fatigue',
                    'Welding: Structural repair welds verified for quality and compliance with approved welding / NDT procedures',
                    'Mechanical: Gearboxes, reducers, couplings and shafts checked for alignment, oil leaks and adequate lubrication',
                    'Mechanical: Drive belts, chains, sprockets, pulleys and wire ropes checked for proper tension, wear and fraying',
                    'Mechanical: Hydraulic / pneumatic cylinders, hoses, fittings, valves and pressure gauges free from leaks and damage',
                    'Mechanical: Fail-safe / secondary mechanical locking latches and anti-rollback mechanisms operational',
                    'Mechanical: Gondola / car suspension arms, yokes and secondary safety cables/chains secure',
                    'Access & Guarding: Handrails, toe-boards, non-slip stair treads and entrance/exit gate latches secure',
                ],
            ],
            'operational' => [
                'number' => 6,
                'title'  => 'SECTION 6 – OPERATIONAL AND FUNCTIONAL TESTING',
                'short'  => 'Operational Testing',
                'badge'  => 'Live Run & Performance',
                'items'  => [
                    'Pre-start safety checks completed',
                    'Ride operates according to manufacturer instructions',
                    'Normal start and stop sequence tested',
                    'Emergency stop function tested',
                    'Braking and stopping performance verified',
                    'Safety interlock response tested',
                    'Power failure response tested',
                    'Abnormal operation response checked',
                    'No abnormal noise or vibration during operation',
                    'Operator control and monitoring verified',
                    'Passenger loading and unloading safety checked',
                    'Test operation completed under controlled conditions',
                    'Operating speed, cycle time, pressure and motor current verified within rated limits',
                    'Smooth acceleration, deceleration and home/park positioning verified',
                    'Dynamic clearance envelope checked (no obstruction or pinch points across full motion)',
                ],
            ],
            'passenger_emergency' => [
                'number' => 7,
                'title'  => 'SECTION 7 – PASSENGER, PUBLIC & EMERGENCY SAFETY',
                'short'  => 'Passenger & Emergency Safety',
                'badge'  => 'Restraints, Rescue & Fire',
                'items'  => [
                    'Passenger safety restraints secure',
                    'Safety belts and locking mechanisms functional',
                    'Passenger seating condition satisfactory',
                    'Maximum passenger capacity displayed',
                    'Minimum/maximum height and age restrictions displayed where applicable',
                    'Safety instructions clearly displayed',
                    'Emergency exit and evacuation arrangements available',
                    'Public access restricted to hazardous areas',
                    'Operator safety instructions available',
                    'Warning signs and restricted-area markings provided',
                    'Emergency: Manual restraint release / passenger rescue and evacuation tools accessible at operator station',
                    'Emergency: Emergency lighting and backup power for safe passenger unloading operational (where applicable)',
                    'Emergency: Electrical-rated fire extinguisher (CO2 / Dry Powder) inspected, tagged and accessible nearby',
                    'Emergency: Perimeter fencing, clearance gates and crowd queue barriers properly positioned outside ride envelope',
                    'Emergency: Emergency contact numbers, assembly/evacuation signage and first-aid access clearly posted',
                ],
            ],
        ];
    }

    public static function defaultMeasurements(): array
    {
        return [
            ['test' => 'Supply voltage', 'measured' => '', 'criteria' => 'Manufacturer / applicable standard', 'result' => ''],
            ['test' => 'Supply frequency', 'measured' => '', 'criteria' => 'Manufacturer / applicable standard', 'result' => ''],
            ['test' => 'Earth continuity resistance', 'measured' => '', 'criteria' => 'Applicable standard', 'result' => ''],
            ['test' => 'Insulation resistance', 'measured' => '', 'criteria' => 'Applicable standard', 'result' => ''],
            ['test' => 'Earth leakage / RCD test', 'measured' => '', 'criteria' => 'Applicable standard', 'result' => ''],
            ['test' => 'Emergency stop response', 'measured' => '', 'criteria' => 'Safety design / manufacturer', 'result' => ''],
            ['test' => 'Brake functional test', 'measured' => '', 'criteria' => 'Manufacturer / applicable standard', 'result' => ''],
            ['test' => 'Functional operation test', 'measured' => '', 'criteria' => 'Manufacturer / applicable standard', 'result' => ''],
        ];
    }

    public static function defaultInstruments(): array
    {
        return [
            ['instrument' => 'Digital Multimeter', 'make_model' => '', 'serial_no' => '', 'calibration_due' => ''],
            ['instrument' => 'Insulation Resistance Tester', 'make_model' => '', 'serial_no' => '', 'calibration_due' => ''],
            ['instrument' => 'Earth Continuity Tester', 'make_model' => '', 'serial_no' => '', 'calibration_due' => ''],
            ['instrument' => 'RCD Tester', 'make_model' => '', 'serial_no' => '', 'calibration_due' => ''],
            ['instrument' => 'Other', 'make_model' => '', 'serial_no' => '', 'calibration_due' => ''],
        ];
    }

    public static function defaultNonConformities(): array
    {
        return [
            ['defect' => '', 'risk_level' => '', 'action' => '', 'closure_status' => ''],
            ['defect' => '', 'risk_level' => '', 'action' => '', 'closure_status' => ''],
            ['defect' => '', 'risk_level' => '', 'action' => '', 'closure_status' => ''],
        ];
    }

    public static function resultOptions(): array
    {
        return [
            'SATISFACTORY'          => 'SATISFACTORY – No outstanding safety-related non-conformities.',
            'CONDITIONAL'           => 'CONDITIONAL – Outstanding issues requiring resolution before acceptance.',
            'UNSATISFACTORY'        => 'UNSATISFACTORY – Not acceptable for operation.',
            'RE-INSPECTION REQUIRED'=> 'RE-INSPECTION REQUIRED.',
        ];
    }

    public static function inspectionTypes(): array
    {
        return ['Initial', 'Periodic', 'Annual', 'Re-inspection'];
    }

    /**
     * Build default structured payload (Sections 1-11) for new forms or missing checklist_data.
     */
    public static function defaultElectricalData(): array
    {
        $sections = [];
        foreach (self::electricalSections() as $key => $sec) {
            $rows = [];
            foreach ($sec['items'] as $idx => $label) {
                $rows[] = [
                    'no'     => $idx + 1,
                    'item'   => $label,
                    'status' => 'OK',
                    'remark' => '',
                ];
            }
            $sections[$key] = $rows;
        }

        return [
            'meta' => [
                'document_no'         => self::DEFAULT_DOCUMENT_NO,
                'revision'            => self::DEFAULT_REVISION,
                'inspection_type'     => 'Periodic',
                'inspection_category' => 'Electrical Amusement Rides',
                'applicable_standard' => self::DEFAULT_APPLICABLE_STANDARD,
            ],
            'general' => [
                'amusement_park_name'  => '',
                'year_of_installation' => '',
                'rated_voltage'        => '',
                'rated_frequency'      => '',
                'rated_power'          => '',
                'control_panel_id'     => '',
            ],
            'sections'          => $sections,
            'measurements'      => self::defaultMeasurements(),
            'instruments'       => self::defaultInstruments(),
            'non_conformities'  => self::defaultNonConformities(),
            'result' => [
                'status'            => 'SATISFACTORY',
                'technical_remarks' => '',
            ],
            'declaration' => [
                'prepared_name'  => '',
                'prepared_date'  => '',
                'reviewed_name'  => '',
                'reviewed_date'  => '',
                'approved_name'  => '',
                'approved_date'  => '',
            ],
        ];
    }

    /**
     * Parse structured Electrical Ride checklist inputs from HTTP Request.
     */
    public static function fromRequest(Request $request): array
    {
        $defaults = self::defaultElectricalData();

        $meta = [
            'document_no'         => $request->input('document_no') ?: self::DEFAULT_DOCUMENT_NO,
            'revision'            => $request->input('checklist_revision', self::DEFAULT_REVISION),
            'inspection_type'     => $request->input('inspection_type', 'Periodic'),
            'inspection_category' => $request->input('inspection_category', 'Electrical Amusement Rides'),
            'applicable_standard' => $request->input('applicable_standard') ?: self::DEFAULT_APPLICABLE_STANDARD,
        ];

        $general = [
            'amusement_park_name'  => (string) $request->input('amusement_park_name', ''),
            'year_of_installation' => (string) $request->input('year_of_installation', ''),
            'rated_voltage'        => (string) $request->input('rated_voltage', ''),
            'rated_frequency'      => (string) $request->input('rated_frequency', ''),
            'rated_power'          => (string) $request->input('rated_power', ''),
            'control_panel_id'     => (string) $request->input('control_panel_id', ''),
        ];

        $sectionsInput = $request->input('el_sections', []);
        if (!is_array($sectionsInput)) {
            $sectionsInput = [];
        }
        $sections = [];
        foreach (self::electricalSections() as $key => $sec) {
            $submittedRows = is_array($sectionsInput[$key] ?? null) ? $sectionsInput[$key] : [];
            $rows = [];
            foreach ($sec['items'] as $idx => $defaultLabel) {
                $submitted = is_array($submittedRows[$idx] ?? null) ? $submittedRows[$idx] : [];
                $status = strtoupper((string) ($submitted['status'] ?? 'OK'));
                if (!in_array($status, ['OK', 'NG', 'N/A'], true)) {
                    $status = 'OK';
                }
                $rows[] = [
                    'no'     => $idx + 1,
                    'item'   => (string) ($submitted['item'] ?? $defaultLabel),
                    'status' => $status,
                    'remark' => trim((string) ($submitted['remark'] ?? '')),
                ];
            }
            $sections[$key] = $rows;
        }

        $measInput = $request->input('el_measurements', []);
        if (!is_array($measInput)) {
            $measInput = [];
        }
        $measurements = [];
        foreach ($defaults['measurements'] as $idx => $def) {
            $row = is_array($measInput[$idx] ?? null) ? $measInput[$idx] : [];
            $measurements[] = [
                'test'     => (string) ($row['test'] ?? $def['test']),
                'measured' => trim((string) ($row['measured'] ?? '')),
                'criteria' => trim((string) ($row['criteria'] ?? $def['criteria'])),
                'result'   => trim((string) ($row['result'] ?? '')),
            ];
        }

        $instInput = $request->input('el_instruments', []);
        if (!is_array($instInput)) {
            $instInput = [];
        }
        $instruments = [];
        foreach ($defaults['instruments'] as $idx => $def) {
            $row = is_array($instInput[$idx] ?? null) ? $instInput[$idx] : [];
            $instruments[] = [
                'instrument'      => (string) ($row['instrument'] ?? $def['instrument']),
                'make_model'      => trim((string) ($row['make_model'] ?? '')),
                'serial_no'       => trim((string) ($row['serial_no'] ?? '')),
                'calibration_due' => trim((string) ($row['calibration_due'] ?? '')),
            ];
        }

        $ncInput = $request->input('el_non_conformities', []);
        if (!is_array($ncInput)) {
            $ncInput = [];
        }
        $nonConformities = [];
        foreach ($ncInput as $row) {
            if (!is_array($row)) {
                continue;
            }
            $defect = trim((string) ($row['defect'] ?? ''));
            $risk   = trim((string) ($row['risk_level'] ?? ''));
            $action = trim((string) ($row['action'] ?? ''));
            $status = trim((string) ($row['closure_status'] ?? ''));
            if ($defect !== '' || $risk !== '' || $action !== '' || $status !== '') {
                $nonConformities[] = [
                    'defect'         => $defect,
                    'risk_level'     => $risk,
                    'action'         => $action,
                    'closure_status' => $status,
                ];
            }
        }
        if (empty($nonConformities)) {
            $nonConformities = self::defaultNonConformities();
        }

        $resultStatus = (string) $request->input('el_result_status', 'SATISFACTORY');
        if (!array_key_exists($resultStatus, self::resultOptions())) {
            $resultStatus = 'SATISFACTORY';
        }

        $result = [
            'status'            => $resultStatus,
            'technical_remarks' => trim((string) $request->input('el_technical_remarks', '')),
        ];

        $declaration = [
            'prepared_name' => trim((string) ($request->input('decl_prepared_name') ?: $request->input('inspector_name', ''))),
            'prepared_date' => trim((string) ($request->input('decl_prepared_date') ?: $request->input('certification_date', ''))),
            'reviewed_name' => trim((string) $request->input('decl_reviewed_name', '')),
            'reviewed_date' => trim((string) ($request->input('decl_reviewed_date') ?: $request->input('certification_date', ''))),
            'approved_name' => trim((string) ($request->input('decl_approved_name') ?: $request->input('branch_manager_name', ''))),
            'approved_date' => trim((string) ($request->input('decl_approved_date') ?: $request->input('certification_date', ''))),
        ];

        return [
            'meta'             => $meta,
            'general'          => $general,
            'sections'         => $sections,
            'measurements'     => $measurements,
            'instruments'      => $instruments,
            'non_conformities' => $nonConformities,
            'result'           => $result,
            'declaration'      => $declaration,
        ];
    }

    /**
     * Map Section 10 result status to legacy overall_status enum (`Passed`, `Conditional`, `Failed`).
     */
    public static function mapResultToOverallStatus(string $resultStatus, ?string $explicitStatus = null): string
    {
        return match ($resultStatus) {
            'SATISFACTORY'           => 'Passed',
            'CONDITIONAL'            => 'Conditional',
            'UNSATISFACTORY'         => 'Failed',
            'RE-INSPECTION REQUIRED' => 'Conditional',
            default                  => in_array($explicitStatus, ['Passed', 'Conditional', 'Failed'], true) ? $explicitStatus : 'Passed',
        };
    }

    /**
     * Flatten Sections 2-7 into legacy `checklist_items` entries so existing summary views also work.
     */
    public static function toLegacyFlatChecklist(array $electricalData): array
    {
        $flat = [];
        $sectionMeta = self::electricalSections();
        foreach (($electricalData['sections'] ?? []) as $key => $rows) {
            $secShort = $sectionMeta[$key]['short'] ?? ucfirst($key);
            foreach ($rows as $row) {
                $status = $row['status'] ?? 'OK';
                $finding = match ($status) {
                    'OK'  => 'Satisfactory',
                    'NG'  => 'Unsatisfactory',
                    'N/A' => 'Not Applicable',
                    default => 'Satisfactory',
                };
                $flat[] = [
                    'section' => "[{$secShort}] " . ($row['item'] ?? ''),
                    'finding' => $finding,
                    'action'  => $row['remark'] ?? '',
                ];
            }
        }
        return $flat;
    }

    /**
     * Merge any stored checklist_data cleanly with defaults so views never encounter missing keys.
     */
    public static function mergeWithDefaults(?array $stored): array
    {
        $defaults = self::defaultElectricalData();
        if (empty($stored) || !is_array($stored)) {
            return $defaults;
        }

        $merged = $defaults;
        foreach (['meta', 'general', 'result', 'declaration'] as $group) {
            if (!empty($stored[$group]) && is_array($stored[$group])) {
                $merged[$group] = array_merge($defaults[$group], $stored[$group]);
            }
        }

        if (!empty($stored['sections']) && is_array($stored['sections'])) {
            foreach ($defaults['sections'] as $key => $defaultRows) {
                if (!empty($stored['sections'][$key]) && is_array($stored['sections'][$key])) {
                    $storedByItem = [];
                    foreach ($stored['sections'][$key] as $r) {
                        if (!empty($r['item'])) {
                            $storedByItem[$r['item']] = $r;
                        }
                    }
                    $newRows = [];
                    foreach ($defaultRows as $idx => $defRow) {
                        $match = $storedByItem[$defRow['item']] ?? ($stored['sections'][$key][$idx] ?? null);
                        if (is_array($match)) {
                            $newRows[] = [
                                'no'     => $idx + 1,
                                'item'   => $defRow['item'],
                                'status' => $match['status'] ?? 'OK',
                                'remark' => $match['remark'] ?? '',
                            ];
                        } else {
                            $newRows[] = $defRow;
                        }
                    }
                    $merged['sections'][$key] = $newRows;
                }
            }
        }

        if (!empty($stored['measurements']) && is_array($stored['measurements'])) {
            $merged['measurements'] = $stored['measurements'];
        }
        if (!empty($stored['instruments']) && is_array($stored['instruments'])) {
            $merged['instruments'] = $stored['instruments'];
        }
        if (!empty($stored['non_conformities']) && is_array($stored['non_conformities'])) {
            $merged['non_conformities'] = $stored['non_conformities'];
        }

        return $merged;
    }
}
