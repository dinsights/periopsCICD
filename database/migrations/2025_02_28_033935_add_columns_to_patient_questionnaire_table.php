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
        Schema::table('patients.patient_questionnaire', function (Blueprint $table) {
            $table->string('token')->nullable();
            $table->unsignedBigInteger('template_id')->nullable();
            $table->tinyInteger('submit_status')->default(0)->comment('0 = Yet To Submit, 1 = Submitted');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patients.patient_questionnaire', function (Blueprint $table) {
            $table->dropColumn('token');
            $table->dropColumn('template_id');
            $table->dropColumn('submit_status');
        });
    }
};
