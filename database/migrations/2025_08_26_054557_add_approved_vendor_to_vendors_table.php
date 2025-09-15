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
        // ✅ Only add the column if it does not exist
        if (!Schema::hasColumn('ren_core.vendors', 'approved_vendor')) {
            Schema::table('ren_core.vendors', function (Blueprint $table) {
                $table->unsignedTinyInteger('approved_vendor')
                      ->default(0)
                      ->after('status');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void 
    {
        // ✅ Only drop if column exists
        if (Schema::hasColumn('ren_core.vendors', 'approved_vendor')) {
            Schema::table('ren_core.vendors', function (Blueprint $table) {
                $table->dropColumn('approved_vendor');
            });
        }
    }
};
