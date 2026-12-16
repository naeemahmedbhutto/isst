<?php

namespace App\Models;

use App\Support\InspectionChecklists;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Inspection extends Model
{
    use HasFactory;

    private static bool $schemaChecked = false;

    protected $fillable = [
        'user_id',
        'reference_no',
        'certificate_title',
        'device_location',
        'permit_number',
        'applicant_name_address',
        'manufacturer_name_address',
        'examination_date',
        'amusement_device_type',
        'equipment_type_header',
        'reference_standard',
        'place_of_inspection',
        'maximum_users',
        'date_of_manufacture',
        'serial_number',
        'device_category',
        'series_type',
        'test_load_applied',
        'device_specifications',
        'device_photo',
        'defects_alterations_repairs',
        'validity_date',
        'checklist_items',
        'checklist_data',
        'certification_text',
        'inspector_name',
        'inspector_title',
        'certification_date',
        'branch_manager_name',
        'branch_manager_title',
        'document_no',
        'company_header_type',
        'checklist_template',
        'inspection_date',
        'service_category',
        'client_name',
        'site_location',
        'equipment_name',
        'equipment_id',
        'overall_status',
        'findings',
        'recommendations',
        'next_inspection_date',
    ];

    protected $casts = [
        'examination_date' => 'date',
        'inspection_date' => 'date',
        'next_inspection_date' => 'date',
        'checklist_items' => 'array',
        'checklist_data' => 'array',
    ];

    /**
     * Safely ensure newer columns exist on older databases where migrations weren't executed yet.
     */
    public static function ensureSchemaColumns(): void
    {
        if (self::$schemaChecked) {
            return;
        }
        self::$schemaChecked = true;

        try {
            if (!Schema::hasTable('inspections')) {
                return;
            }

            $missingEquipmentHeader = !Schema::hasColumn('inspections', 'equipment_type_header');
            $missingTemplate = !Schema::hasColumn('inspections', 'checklist_template');
            $missingChecklistData = !Schema::hasColumn('inspections', 'checklist_data');

            if ($missingEquipmentHeader || $missingTemplate || $missingChecklistData) {
                Schema::table('inspections', function (Blueprint $table) use ($missingEquipmentHeader, $missingTemplate, $missingChecklistData) {
                    if ($missingEquipmentHeader) {
                        $table->string('equipment_type_header')->nullable()->after('amusement_device_type');
                    }
                    if ($missingTemplate) {
                        $table->string('checklist_template')->default('electrical_ride')->nullable()->after('company_header_type');
                    }
                    if ($missingChecklistData) {
                        $table->json('checklist_data')->nullable()->after('checklist_items');
                    }
                });
            }
        } catch (\Throwable $e) {
            // If DB user lacks ALTER privilege or DB is unreachable, caller safely filters columns.
        }
    }

    public static function generateCertificateNumber(): string
    {
        $last = self::where('reference_no', 'like', 'AK-MAM-%')
            ->latest('id')
            ->first();

        if ($last && preg_match('/AK-MAM-(\d+)-(\d+)\/(\d+)\/(\d+)-([A-Za-z0-9]+)/i', $last->reference_no, $m)) {
            $year   = $m[1];
            $batch1 = $m[2];
            $batch2 = $m[3];
            $item   = intval($m[4]) + 1;
            $suffix = $m[5];
        } else {
            $year   = '24';
            $batch1 = '26111';
            $batch2 = '26113';
            $item   = 2;
            $suffix = 'AKC';
        }

        $candidate = "AK-MAM-{$year}-{$batch1}/{$batch2}/{$item}-{$suffix}";
        while (self::where('reference_no', $candidate)->exists()) {
            $item++;
            $candidate = "AK-MAM-{$year}-{$batch1}/{$batch2}/{$item}-{$suffix}";
        }

        return $candidate;
    }

    public static function defaultSections(): array
    {
        return [
            'General condition',
            'Identification labels',
            'Fabric and seams',
            'Inflatable structure',
            'Anchorage points',
            'Tie-downs / ballast',
            'Blower installation',
            'Air inlet / outlet',
            'Inflation pressure',
            'Electrical supply',
            'Cables and connectors',
            'Access and exits',
            'Climbing area',
            'Slide surface',
            'Barriers / protection',
            'Landing area',
            'Operating instructions',
            'Maintenance records',
        ];
    }

    public static function defaultChecklist(): array
    {
        $list = [];
        foreach (self::defaultSections() as $section) {
            $list[] = [
                'section' => $section,
                'finding' => 'Satisfactory',
                'action'  => '',
            ];
        }
        return $list;
    }

    public static function defaultSpecifications(): string
    {
        return "Overall dimensions: 8 × 8 m\n"
             . "Play area: 64 m²\n"
             . "Device type: Electric Inflatable Interactive Amusement Game\n"
             . "Operating system: Electric & Inflatable\n"
             . "Blower rating: Good\n"
             . "Maximum number of users: 8 persons\n"
             . "Maximum load: As per manufacturer specification";
    }

    public static function defaultCertificationText(): string
    {
        return "THIS IS TO CERTIFY THAT the undersigned, a competent inspector, did attend the site for testing to examine and ascertain that this amusement ride / device is safe for its intended use within the specified operating limits, provided that continuous maintenance is carried out and qualified operators are employed.";
    }

    public static function serviceCategories(): array
    {
        return [
            '01 - Amusement Rides Inspection',
            '11 - Inflatable Games Inspection',
            '02 - Inspection Services',
            '03 - Infrastructure Services',
            '04 - Safety & Surveillance',
            '05 - Entertainment Services',
            '06 - Testing & Laboratory Services',
            '07 - Technical Inspection',
            '08 - Environmental Testing',
            '09 - Machinery Inspection',
            '10 - Soil Testing & Analysis',
            '12 - Concrete Slab Inspection',
            '13 - Construction & Building Works',
        ];
    }

    /**
     * Determine whether this inspection uses the comprehensive Electrical Amusement Ride checklist.
     */
    public function isElectricalRide(): bool
    {
        if ($this->checklist_template === 'electrical_ride') {
            return true;
        }

        if ($this->checklist_template === 'inflatable') {
            return false;
        }

        $data = $this->decodeJsonArray($this->checklist_data);
        if (!empty($data['sections'])) {
            return true;
        }

        $items = $this->decodeJsonArray($this->checklist_items);
        return !empty($items['__structured']) && !empty($items['data']['sections']);
    }

    /**
     * Retrieve normalized Sections 1-11 structured checklist data with defaults merged.
     */
    public function getStructuredChecklistAttribute(): array
    {
        $raw = $this->decodeJsonArray($this->checklist_data);
        if (empty($raw)) {
            $items = $this->decodeJsonArray($this->checklist_items);
            if (!empty($items['__structured'])) {
                $raw = $items['data'] ?? [];
            }
        }

        return InspectionChecklists::mergeWithDefaults(!empty($raw) ? $raw : null);
    }

    /**
     * Retrieve flat checklist rows for legacy summary tables regardless of storage envelope.
     */
    public function getFlatChecklistItemsAttribute(): array
    {
        $items = $this->decodeJsonArray($this->checklist_items);
        if (!empty($items['__structured'])) {
            return is_array($items['flat'] ?? null) ? $items['flat'] : [];
        }

        return $items;
    }

    private function decodeJsonArray(mixed $value): array
    {
        if (is_array($value)) {
            return $value;
        }
        if (is_string($value) && $value !== '') {
            $decoded = json_decode($value, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }
        return [];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
