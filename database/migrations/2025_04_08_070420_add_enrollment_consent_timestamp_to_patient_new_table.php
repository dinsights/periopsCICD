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
        Schema::table('patients.patient_new', function (Blueprint $table) {
            $table->timestamp('enrollment_consent_timestamp')->nullable()->after('enrollment_consentlink_created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patients.patient_new', function (Blueprint $table) {
            $table->dropColumn('enrollment_consent_timestamp');
        });
    }
};
