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

        Schema::table('patients.patient_lab_recs', function (Blueprint $table) {
        if (!Schema::hasColumn('patients.patient_lab_recs', 'status')) {
            $table->integer('status')->default(1);
        }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table(
            'patients.patient_lab_recs',
            function (Blueprint $table) {
                $table->dropColumn('status');
            }
        );
    }
};
