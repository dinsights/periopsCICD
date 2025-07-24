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
             $table->dateTime('last_access_time')->nullable()->after('column_before'); // replace 'column_before' with existing column
            $table->integer('preview_count')->default(0)->after('last_access_time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patients.patient_upload_file', function (Blueprint $table) {
             $table->dropColumn(['last_access_time', 'preview_count']);
        });
    }
};
