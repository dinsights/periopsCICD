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
        Schema::table('ren_core.fax_log_history', function (Blueprint $table) {
             $table->unsignedBigInteger('patient_referral_id')->nullable()->after('id'); // adjust 'after' as needed
            $table->string('fax_from', 255)->nullable()->after('patient_referral_id');
            $table->string('fax_to', 255)->nullable()->after('fax_from');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ren_core.fax_log_history', function (Blueprint $table) {
              $table->dropColumn(['patient_referral_id', 'fax_from', 'fax_to']);
        });
    }
};
