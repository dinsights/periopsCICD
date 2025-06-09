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
        // Schema::table('vendors_services', function (Blueprint $table) {
        //     //
        // });

        DB::statement('ALTER TABLE ren_core.vendors_services ALTER COLUMN service_id TYPE BIGINT USING service_id::BIGINT');
    
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        
        DB::statement('ALTER TABLE ren_core.vendors_services ALTER COLUMN service_id TYPE VARCHAR(255)');
        // Schema::table('vendors_services', function (Blueprint $table) {
        //     //
        // });
    }
};
