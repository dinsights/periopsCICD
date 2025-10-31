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
        Schema::table('ren_core.vendors', function (Blueprint $table) {
            $table->unsignedTinyInteger('approved_vendor')->default(0)->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ren_core.vendors', function (Blueprint $table) {
            $table->dropColumn('approved_vendor');
        });
    }
};
