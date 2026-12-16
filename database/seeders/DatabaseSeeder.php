<?php

namespace Database\Seeders;

use App\Models\Inspection;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $manager = User::updateOrCreate(
            ['email' => 'adnanmanager18@gmail.com'],
            [
                'name' => 'Engineer Adnan Bajwa',
                'role' => 'Manager',
                'phone' => '+966 59 247 2531',
                'password' => Hash::make('password123'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'inspector@sts-inspection.sa'],
            [
                'name' => 'Mohammad Almansour',
                'role' => 'Inspector',
                'phone' => '+966 53 007 2322',
                'password' => Hash::make('password123'),
            ]
        );

        // Exact sample certificate from the user's PDF
        Inspection::updateOrCreate(
            ['reference_no' => 'AK-MAM-24-26111/26113/2-AKC'],
            [
                'user_id' => $manager->id,
                'certificate_title' => "CERTIFICATE OF THOROUGH EXAMINATION\nOF AN INFLATABLE AMUSEMENT DEVICE",
                'device_location' => 'مهرجان خيمة المدينة / Al Madinah Tent Festival',
                'permit_number' => '2608060108',
                'applicant_name_address' => 'مؤسسة دسار الحجاز / Disar Al Hijaz Establishment',
                'manufacturer_name_address' => 'China - الصين',
                'examination_date' => '2026-10-25',
                'amusement_device_type' => 'Inflatable Slide with Climbing Area',
                'reference_standard' => 'EN 14912-1:2019',
                'place_of_inspection' => 'Al Madinah',
                'maximum_users' => '8',
                'date_of_manufacture' => '2019',
                'serial_number' => 'INF-SLD-2019-003',
                'device_category' => 'Electric Inflatable',
                'series_type' => 'Electric Inflatable Interactive Game',
                'test_load_applied' => 'Assessed',
                'device_specifications' => Inspection::defaultSpecifications(),
                'device_photo' => null,
                'defects_alterations_repairs' => 'Checked',
                'validity_date' => '25 / 4 / 2027',
                'checklist_items' => Inspection::defaultChecklist(),
                'certification_text' => Inspection::defaultCertificationText(),
                'inspector_name' => 'Mohammad Almansour',
                'inspector_title' => 'Inspection Engineer',
                'certification_date' => 'Dec 2,2026',
                'branch_manager_name' => 'Mouhanad Ahmad',
                'branch_manager_title' => 'Branch Manager',
                'document_no' => 'ISST-CHK-EL-001',
                'company_header_type' => 'sts',
                // Legacy fields
                'inspection_date' => '2026-10-25',
                'service_category' => '11 - Inflatable Games Inspection',
                'client_name' => 'Disar Al Hijaz Establishment (مؤسسة دسار الحجاز)',
                'site_location' => 'Al Madinah Tent Festival',
                'equipment_name' => 'Inflatable Slide with Climbing Area',
                'equipment_id' => 'INF-SLD-2019-003',
                'overall_status' => 'Passed',
                'findings' => 'All 18 technical and safety examination sections checked and found Satisfactory.',
                'recommendations' => 'Ensure continuous routine inspection and qualified operator supervision during public operation.',
                'next_inspection_date' => '2027-04-25',
            ]
        );
    }
}
