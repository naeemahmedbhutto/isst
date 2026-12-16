<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inspections', function (Blueprint $table) {
            if (!Schema::hasColumn('inspections', 'checklist_template')) {
                $table->string('checklist_template')->default('electrical_ride')->after('company_header_type');
            }
            if (!Schema::hasColumn('inspections', 'checklist_data')) {
                $table->json('checklist_data')->nullable()->after('checklist_items');
            }
        });
    }

    public function down(): void
    {
        Schema::table('inspections', function (Blueprint $table) {
            if (Schema::hasColumn('inspections', 'checklist_data')) {
                $table->dropColumn('checklist_data');
            }
            if (Schema::hasColumn('inspections', 'checklist_template')) {
                $table->dropColumn('checklist_template');
            }
        });
    }
};
