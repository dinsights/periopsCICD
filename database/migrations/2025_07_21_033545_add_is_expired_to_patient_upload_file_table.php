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
        Schema::table('patients.patient_upload_file', function (Blueprint $table) {
             $table->smallInteger('is_Expired')->default(0)->after('preview_count');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patients.patient_upload_file', function (Blueprint $table) {
             $table->dropColumn('is_Expired');
        });
    }
};
