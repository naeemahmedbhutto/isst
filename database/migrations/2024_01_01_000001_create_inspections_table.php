<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('reference_no')->unique(); // Certificate No.
            $table->string('certificate_title')->nullable()->default('CERTIFICATE OF THOROUGH EXAMINATION OF AN INFLATABLE AMUSEMENT DEVICE');

            // Page 1: Location & Applicant Information
            $table->string('device_location')->nullable();
            $table->string('permit_number')->nullable();
            $table->string('applicant_name_address')->nullable();
            $table->string('manufacturer_name_address')->nullable();
            $table->date('examination_date')->nullable();

            // Page 1: Device Details & Specifications
            $table->string('amusement_device_type')->nullable();
            $table->string('reference_standard')->nullable();
            $table->string('place_of_inspection')->nullable();
            $table->string('maximum_users')->nullable();
            $table->string('date_of_manufacture')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('device_category')->nullable();
            $table->string('series_type')->nullable();
            $table->string('test_load_applied')->nullable();
            $table->text('device_specifications')->nullable();
            $table->string('device_photo')->nullable(); // Uploaded photo path

            // Page 1: Defects & Validity
            $table->string('defects_alterations_repairs')->nullable();
            $table->string('validity_date')->nullable();

            // Page 2: 18-Point Technical & Safety Checklist (JSON: section, finding, action)
            $table->json('checklist_items')->nullable();

            // Page 2: Certification Statement & Signatures
            $table->text('certification_text')->nullable();
            $table->string('inspector_name')->nullable();
            $table->string('inspector_title')->nullable();
            $table->string('certification_date')->nullable();
            $table->string('branch_manager_name')->nullable();
            $table->string('branch_manager_title')->nullable();
            $table->string('document_no')->nullable()->default('DOC.NO.QF/DC-THC-02(REV0)');
            $table->string('company_header_type')->default('tuv_sud'); // tuv_sud or sts

            // Backward Compatibility / Dashboard Fields
            $table->date('inspection_date')->nullable();
            $table->string('service_category')->default('11 - Inflatable Games Inspection');
            $table->string('client_name')->nullable();
            $table->string('site_location')->nullable();
            $table->string('equipment_name')->nullable();
            $table->string('equipment_id')->nullable();
            $table->enum('overall_status', ['Passed', 'Conditional', 'Failed'])->default('Passed');
            $table->text('findings')->nullable();
            $table->text('recommendations')->nullable();
            $table->date('next_inspection_date')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inspections');
    }
};
