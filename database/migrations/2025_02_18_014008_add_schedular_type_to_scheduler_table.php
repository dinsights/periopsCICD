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
        Schema::table('ren_core.scheduler', function (Blueprint $table) {
            $table->tinyInteger('scheduler_type')->after('day_before_surgery')->default(0)->comment('0 = Pre-Surgery, 1 = Post-Surgery');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ren_core.scheduler', function (Blueprint $table) {
            $table->dropColumn('scheduler_type');
        });
    }
};
