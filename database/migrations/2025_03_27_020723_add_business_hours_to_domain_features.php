<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ren_core.domain_features', function (Blueprint $table) {
            $table->time('business_start_time')->nullable();
            $table->time('business_end_time')->nullable()->after('business_start_time');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ren_core.domain_features', function (Blueprint $table) {
            $table->dropColumn(['business_start_time', 'business_end_time']);
        });
    }
};