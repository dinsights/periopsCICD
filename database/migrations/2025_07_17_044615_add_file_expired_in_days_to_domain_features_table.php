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
        Schema::table('ren_core.domain_features', function (Blueprint $table) {
            $table->integer('file_expired')->nullable()->after('template_text');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('domain_features', function (Blueprint $table) {
            $table->dropColumn('file_expired');
        });
    }
};
