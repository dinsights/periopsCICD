<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('patients.patient_vendor_refferal', function (Blueprint $table) {
            $table->string('relevant_clinical_notes')->nullable()->after('comment');
            $table->string('site_specific_instructions')->nullable()->after('relevant_clinical_notes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patients.patient_vendor_refferal', function (Blueprint $table) {
            $table->dropColumn('relevant_clinical_notes');
             $table->dropColumn('site_specific_instructions');
        });
    }
};
