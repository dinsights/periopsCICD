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
            $table->string('attachment_documents', 255)->nullable()->after('devices');
        });
    } 

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patients.patient_vendor_refferal', function (Blueprint $table) {
            $table->dropColumn('attachment_documents');
        });
    }
};
